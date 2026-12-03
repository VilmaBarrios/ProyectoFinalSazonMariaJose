<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Account;

class EstadosFinancierosController extends Controller
{
    private function obtenerDatosContables(): array
    {
        $claseServicio = 'App\\Services\\Analisis\\AccountingService';

        if (class_exists($claseServicio)) {
            $service = app($claseServicio);
            $ventas = (float) $service->totalPorTipo('ingreso');
            $costoProd = $service->estadoCostoProduccion();
            $costoVentas = is_array($costoProd)
                ? (float) ($costoProd['costo_produccion'] ?? $costoProd['total'] ?? 0)
                : (float) $costoProd;
            $gastosOp = (float) $service->totalPorTipo('gasto');
            $balanza = $service->balanzaComprobacion();

            return compact('ventas', 'costoVentas', 'gastosOp', 'balanza');
        }

        $cuentas = Account::with('details')->orderBy('code')->get();
        $balanza = [];
        $ventas = 0.0;
        $costoVentas = 0.0;
        $gastosOp = 0.0;

        foreach ($cuentas as $cuenta) {
            $debe = (float) $cuenta->details->sum('debit');
            $haber = (float) $cuenta->details->sum('credit');
            $saldo = $cuenta->nature === 'deudora' ? ($debe - $haber) : ($haber - $debe);

            $balanza[] = [
                'code' => $cuenta->code,
                'name' => $cuenta->name,
                'type' => $cuenta->type,
                'nature' => $cuenta->nature,
                'debe' => $debe,
                'haber' => $haber,
                'saldo' => $saldo,
            ];

            if ($cuenta->type === 'ingreso') {
                $ventas += $saldo;
            } elseif ($cuenta->type === 'costo') {
                $costoVentas += $saldo;
            } elseif ($cuenta->type === 'gasto') {
                $gastosOp += $saldo;
            }
        }

        return compact('ventas', 'costoVentas', 'gastosOp', 'balanza');
    }

    public function estadoResultados()
    {
        $datos = $this->obtenerDatosContables();

        $ventas = $datos['ventas'];
        $costoProduccion = $datos['costoVentas'];
        $utilidadBruta = $ventas - $costoProduccion;
        $gastosOperacion = $datos['gastosOp'];
        $utilidadNeta = $utilidadBruta - $gastosOperacion;

        return view('reportes.estado-resultados', compact(
            'ventas',
            'costoProduccion',
            'utilidadBruta',
            'gastosOperacion',
            'utilidadNeta'
        ));
    }

    public function balanceGeneral()
    {
        $datos = $this->obtenerDatosContables();

        $utilidadNeta = $datos['ventas'] - $datos['costoVentas'] - $datos['gastosOp'];

        $activos = [];
        $pasivos = [];
        $patrimonio = [];

        foreach ($datos['balanza'] as $fila) {
            $saldo = (float) ($fila['saldo'] ?? 0);
            if (abs($saldo) < 0.005) {
                continue;
            }

            if ($fila['type'] === 'activo') {
                $activos[] = $fila;
            } elseif ($fila['type'] === 'pasivo') {
                $pasivos[] = $fila;
            } elseif ($fila['type'] === 'patrimonio' || $fila['type'] === 'capital') {
                $patrimonio[] = $fila;
            }
        }

        $totalActivos = array_sum(array_column($activos, 'saldo'));
        $totalPasivos = array_sum(array_column($pasivos, 'saldo'));
        $totalPatrimonioBase = array_sum(array_column($patrimonio, 'saldo'));
        $totalPatrimonio = $totalPatrimonioBase + $utilidadNeta;
        $totalPasivoMasPatrimonio = $totalPasivos + $totalPatrimonio;
        $cuadrado = round($totalActivos, 2) === round($totalPasivoMasPatrimonio, 2);

        return view('reportes.balance-general', compact(
            'activos',
            'pasivos',
            'patrimonio',
            'utilidadNeta',
            'totalActivos',
            'totalPasivos',
            'totalPatrimonio',
            'totalPasivoMasPatrimonio',
            'cuadrado'
        ));
    }
}