<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Account;

class EstadosFinancierosController extends Controller
{
    /**
     * Obtiene y consolida los saldos contables del periodo.
     * Utiliza AccountingService si está disponible o calcula directamente desde el catálogo de cuentas.
     */
    private function obtenerDatosContables(): array
    {
        $claseServicio = 'App\\Services\\Analisis\\AccountingService';

        // Prioriza el servicio centralizado de análisis contable si existe en el proyecto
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

        // Respaldo directo: consulta las cuentas con sus movimientos (debe y haber)
        $cuentas = Account::with('details')->orderBy('code')->get();
        $balanza = [];
        $ventas = 0.0;
        $costoVentas = 0.0;
        $gastosOp = 0.0;

        foreach ($cuentas as $cuenta) {
            $debe = (float) $cuenta->details->sum('debit');
            $haber = (float) $cuenta->details->sum('credit');
            // Determina el saldo final respetando la naturaleza deudora o acreedora de la cuenta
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

            // Acumula los totales de las cuentas de resultado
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

    /**
     * Genera el Estado de Resultados Integral del periodo.
     * Calcula utilidad bruta y utilidad neta a partir de ingresos, costos y gastos operativos.
     */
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

    /**
     * Genera el Balance General Final (Estado de Situación Financiera).
     * Clasifica activos, pasivos y patrimonio, integrando la utilidad neta y validando A = P + C.
     */
    public function balanceGeneral()
    {
        $datos = $this->obtenerDatosContables();

        // Resultado del ejercicio que se incorpora al patrimonio
        $utilidadNeta = $datos['ventas'] - $datos['costoVentas'] - $datos['gastosOp'];

        $activos = [];
        $pasivos = [];
        $patrimonio = [];

        // Clasifica las cuentas patrimoniales omitiendo aquellas con saldo cero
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

        // Totales por grupo y verificación de la ecuación contable (Activo = Pasivo + Patrimonio)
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