<?php

namespace App\Http\Controllers\Analisis;

use App\Http\Controllers\Controller;
use App\Services\Analisis\ServicioContable;
use Illuminate\Http\Request;

class ServicioContableController extends Controller
{
    public function __construct(private ServicioContable $contabilidad) {}

    // Revisa que las fechas del filtro estén bien
    private function fechas(Request $request): array
    {
        $datos = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        return [$datos['desde'] ?? null, $datos['hasta'] ?? null];
    }

    // Pantalla del libro mayor
    public function mayor(Request $request)
    {
        [$desde, $hasta] = $this->fechas($request);
        $cuentas = $this->contabilidad->libroMayor($desde, $hasta);

        return view('analisis.mayor', compact('cuentas', 'desde', 'hasta'));
    }

    // Pantalla de la balanza de comprobación
    public function balanza(Request $request)
    {
        [$desde, $hasta] = $this->fechas($request);
        $balanza = $this->contabilidad->balanzaComprobacion($desde, $hasta);

        return view('analisis.balanza', compact('balanza', 'desde', 'hasta'));
    }

    // Pantalla del estado de costo de producción
    public function costos(Request $request)
    {
        [$desde, $hasta] = $this->fechas($request);
        $costos = $this->contabilidad->estadoCostoProduccion($desde, $hasta);

        return view('analisis.costos', compact('costos', 'desde', 'hasta'));
    }
}