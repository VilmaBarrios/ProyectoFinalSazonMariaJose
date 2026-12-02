<?php

namespace App\Services\Analisis;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ServicioContable
{
    // Nombres de las tablas, si alguno cambia solo se cambia aquí
    const T_CUENTAS  = 'accounts';
    const T_ASIENTOS = 'journal_entries';
    const T_LINEAS   = 'entry_details';
    const FK_ASIENTO = 'journal_entry_id';
    const FK_CUENTA  = 'account_id';
    const COL_DEBE   = 'debit';
    const COL_HABER  = 'credit';
    const COL_FECHA  = 'date';

    // Saca todos los movimientos de las partidas entre las fechas
    private function movimientos($desde = null, $hasta = null): Collection
    {
        return DB::table(self::T_LINEAS . ' as l')
            ->join(self::T_ASIENTOS . ' as a', 'a.id', '=', 'l.' . self::FK_ASIENTO)
            ->join(self::T_CUENTAS . ' as c', 'c.id', '=', 'l.' . self::FK_CUENTA)
            ->when($desde, fn ($q) => $q->whereDate('a.' . self::COL_FECHA, '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('a.' . self::COL_FECHA, '<=', $hasta))
            ->select(
                'l.' . self::FK_CUENTA . ' as account_id',
                'l.' . self::COL_DEBE . ' as debit',
                'l.' . self::COL_HABER . ' as credit',
                'a.id as asiento_id', 'a.' . self::COL_FECHA . ' as fecha', 'a.description as concepto',
                'c.code', 'c.name', 'c.type', 'c.nature', 'c.cost_element'
            )
            ->orderBy('c.code')
            ->orderBy('a.' . self::COL_FECHA)
            ->orderBy('a.id')
            ->get();
    }

    // Revisa si la cuenta es deudora
    public function esDeudora(?string $naturaleza): bool
    {
        return in_array(strtolower((string) $naturaleza), ['deudora', 'debit', 'debe', 'd']);
    }

    // Saldo: si es deudora es debe - haber, si es acreedora es haber - debe
    private function saldo(float $debe, float $haber, ?string $naturaleza): float
    {
        return round($this->esDeudora($naturaleza) ? $debe - $haber : $haber - $debe, 2);
    }

    // Arma cada línea que se pone en la cuenta T
    private function renglon($l, string $campo): array
    {
        return [
            'fecha'    => $l->fecha,
            'asiento'  => $l->asiento_id,
            'concepto' => $l->concepto,
            'monto'    => round((float) $l->$campo, 2),
        ];
    }

    // Libro mayor: una cuenta T por cada cuenta que tuvo movimiento
    public function libroMayor($desde = null, $hasta = null): Collection
    {
        return $this->movimientos($desde, $hasta)
            ->groupBy('account_id')
            ->map(function ($lineas) {
                $c     = $lineas->first();
                $debe  = round($lineas->sum(fn ($l) => (float) $l->debit), 2);
                $haber = round($lineas->sum(fn ($l) => (float) $l->credit), 2);

                return [
                    'id'          => $c->account_id,
                    'codigo'      => $c->code,
                    'nombre'      => $c->name,
                    'tipo'        => $c->type,
                    'naturaleza'  => $c->nature,
                    'cargos'      => $lineas->filter(fn ($l) => (float) $l->debit > 0)->map(fn ($l) => $this->renglon($l, 'debit'))->values(),
                    'abonos'      => $lineas->filter(fn ($l) => (float) $l->credit > 0)->map(fn ($l) => $this->renglon($l, 'credit'))->values(),
                    'total_debe'  => $debe,
                    'total_haber' => $haber,
                    'saldo'       => $this->saldo($debe, $haber, $c->nature),
                ];
            })
            ->values();
    }

    // Balanza de comprobación con sumas y saldos
    public function balanzaComprobacion($desde = null, $hasta = null): array
    {
        $filas = $this->libroMayor($desde, $hasta)->map(function ($c) {
            $neto = round($c['total_debe'] - $c['total_haber'], 2);

            return [
                'codigo'   => $c['codigo'],
                'nombre'   => $c['nombre'],
                'debe'     => $c['total_debe'],
                'haber'    => $c['total_haber'],
                'deudor'   => $neto > 0 ? $neto : 0,
                'acreedor' => $neto < 0 ? -$neto : 0,
            ];
        });

        $totales = [
            'total_debe'     => round($filas->sum('debe'), 2),
            'total_haber'    => round($filas->sum('haber'), 2),
            'total_deudor'   => round($filas->sum('deudor'), 2),
            'total_acreedor' => round($filas->sum('acreedor'), 2),
        ];

        // Si las sumas y los saldos son iguales, la balanza cuadra
        $cuadra = abs($totales['total_debe'] - $totales['total_haber']) < 0.01
            && abs($totales['total_deudor'] - $totales['total_acreedor']) < 0.01;

        return ['filas' => $filas] + $totales + ['cuadra' => $cuadra];
    }

    // Estado de costo de producción: MPD + MOD + CIF
    public function estadoCostoProduccion($desde = null, $hasta = null): array
    {
        $elementos = [
            'MPD' => 'Materia prima directa',
            'MOD' => 'Mano de obra directa',
            'CIF' => 'Costos indirectos de fabricación',
        ];

        $movs = $this->movimientos($desde, $hasta)->filter(fn ($l) => ! empty($l->cost_element));
        $resultado = [];

        foreach ($elementos as $clave => $nombre) {
            $detalle = $movs
                ->filter(fn ($l) => strtoupper($l->cost_element) === $clave)
                ->groupBy('account_id')
                ->map(fn ($g) => [
                    'codigo' => $g->first()->code,
                    'nombre' => $g->first()->name,
                    'monto'  => round($g->sum(fn ($l) => (float) $l->debit - (float) $l->credit), 2),
                ])
                ->values();

            $resultado[$clave] = [
                'nombre'   => $nombre,
                'detalle'  => $detalle,
                'subtotal' => round($detalle->sum('monto'), 2),
            ];
        }

        return [
            'elementos'   => $resultado,
            'costo_total' => round(collect($resultado)->sum('subtotal'), 2),
        ];
    }

    // Total de un tipo de cuenta (ingresos, gastos, etc.), lo usa Reportes
    public function totalPorTipo(string $tipo, $desde = null, $hasta = null): float
    {
        return round(
            $this->libroMayor($desde, $hasta)
                ->filter(fn ($c) => strtolower((string) $c['tipo']) === strtolower($tipo))
                ->sum('saldo'),
            2
        );
    }
}