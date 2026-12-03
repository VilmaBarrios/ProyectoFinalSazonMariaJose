<?php

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Evidence;
use App\Models\InvestmentAlternative;
use App\Services\Analisis\EconomicService;
use Illuminate\Http\Request;

class PublicoController extends Controller
{
    /**
     * Página de bienvenida del sitio público (/).
     * Cuenta cuántas alternativas y evidencias hay registradas para mostrarlas en las tarjetas.
     */
    public function inicio()
    {
        $totalAlternativas = InvestmentAlternative::count();
        $totalEvidencias = Evidence::count();

        return view('publico.inicio', compact('totalAlternativas', 'totalEvidencias'));
    }

    /**
     * Vista pública de resumen financiero (/resumen-financiero).
     * Consolida ingresos, costos, gastos, activos, pasivos y patrimonio desde las cuentas.
     */
    public function resumen()
    {
        $cuentas = Account::with('details')->get();
        $ventas = 0.0;
        $costos = 0.0;
        $gastos = 0.0;
        $activos = 0.0;
        $pasivos = 0.0;
        $patrimonio = 0.0;

        foreach ($cuentas as $cuenta) {
            $debe = (float) $cuenta->details->sum('debit');
            $haber = (float) $cuenta->details->sum('credit');
            // Calcula el saldo según la naturaleza contable de la cuenta
            $saldo = $cuenta->nature === 'deudora' ? ($debe - $haber) : ($haber - $debe);

            match ($cuenta->type) {
                'ingreso' => $ventas += $saldo,
                'costo' => $costos += $saldo,
                'gasto' => $gastos += $saldo,
                'activo' => $activos += $saldo,
                'pasivo' => $pasivos += $saldo,
                'patrimonio', 'capital' => $patrimonio += $saldo,
                default => null,
            };
        }

        // Utilidad neta = Ingresos - Costos - Gastos
        $utilidadNeta = $ventas - $costos - $gastos;

        return view('publico.resumen', compact(
            'ventas',
            'costos',
            'gastos',
            'utilidadNeta',
            'activos',
            'pasivos',
            'patrimonio'
        ));
    }

    /**
     * Vista pública de comparativa de equipos (/comparativa-equipos).
     * Utiliza EconomicService para comparar VPN, TIR, CAUE y B/C entre alternativas.
     */
    public function comparativa(EconomicService $economic)
    {
        $alternativas = InvestmentAlternative::orderBy('code')->get();
        $resultado = null;
        $error = null;

        // La comparación económica requiere al menos 2 alternativas
        if ($alternativas->count() >= 2) {
            try {
                $resultado = $economic->comparar(
                    $alternativas->map(fn ($a) => $a->toEconomicArray())->all()
                );
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        return view('publico.comparativa', compact('alternativas', 'resultado', 'error'));
    }

    /**
     * Buscador y repositorio público de evidencias (/evidencias).
     * Permite filtrar por palabra clave, tipo de documento y año.
     */
    public function evidencias(Request $request)
    {
        // Carga la relación polimórfica 'evidenceable' (partida o alternativa)
        $query = Evidence::with('evidenceable')->orderByDesc('date');

        // Filtro de búsqueda por título, proveedor/fuente o número de anexo
        if ($request->filled('q')) {
            $busqueda = $request->input('q');
            $query->where(function ($q) use ($busqueda) {
                $q->where('title', 'like', "%{$busqueda}%")
                  ->orWhere('source', 'like', "%{$busqueda}%")
                  ->orWhere('annex', 'like', "%{$busqueda}%");
            });
        }

        // Filtro por tipo (factura, cotización, recibo, etc.)
        if ($request->filled('tipo')) {
            $query->where('type', $request->input('tipo'));
        }

        // Filtro por año de emisión del documento
        if ($request->filled('periodo')) {
            $query->whereYear('date', $request->input('periodo'));
        }

        // Pagina de 12 en 12 conservando los filtros en la URL
        $evidencias = $query->paginate(12)->withQueryString();
        $tipos = Evidence::TIPOS;
        $periodos = Evidence::whereNotNull('date')
            ->selectRaw('DISTINCT YEAR(date) as anio')
            ->orderByDesc('anio')
            ->pluck('anio');

        return view('publico.evidencias', compact('evidencias', 'tipos', 'periodos'));
    }
}