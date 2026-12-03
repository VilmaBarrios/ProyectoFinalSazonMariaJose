{{-- Hereda la plantilla principal del panel administrativo (menú lateral, barra superior y estilos) --}}
@extends('layouts.app')

{{-- Define el título de la pestaña del navegador y el encabezado de la barra superior --}}
@section('title', 'Estado de Resultados')

@section('content')
{{-- Estilos exclusivos para impresión: ocultan menús y botones al imprimir o guardar como PDF --}}
<style>
    @media print {
        .menu-lateral, .barra-superior, .pie, .no-imprimir { display: none !important; }
        body, main { background: #fff !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>

{{-- Encabezado de la página con título descriptivo y botón para imprimir --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Estado de Resultados Integral</h1>
        <small class="text-secondary">Resumen de ingresos, costos y gastos operativos · Expresado en dólares ($)</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-imprimir">
        <i class="bi bi-printer"></i> Imprimir estado
    </button>
</div>

{{-- Contenedor principal del estado financiero en formato de tarjeta --}}
<div class="card p-4">
    {{-- Encabezado formal del reporte contable --}}
    <div class="text-center mb-4">
        <h5 class="fw-bold mb-0" style="color: var(--vino)">COMEDOR "EL SAZÓN DE MARÍA JOSÉ"</h5>
        <div class="fw-semibold">Estado de Resultados</div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="text-end" style="width: 180px;">Monto ($)</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Ingresos totales generados por ventas --}}
                    <tr>
                        <td class="fw-semibold">Ingresos por Ventas</td>
                        <td class="text-end fw-semibold">${{ number_format($ventas, 2) }}</td>
                    </tr>

                    {{-- Costo directo asociado a la producción de alimentos --}}
                    <tr>
                        <td>(-) Costo de Producción / Ventas</td>
                        <td class="text-end text-danger">(${{ number_format($costoProduccion, 2) }})</td>
                    </tr>

                    {{-- Margen bruto resultante: Ventas - Costo de Producción --}}
                    <tr class="table-light fw-bold">
                        <td>(=) Utilidad Bruta</td>
                        <td class="text-end">${{ number_format($utilidadBruta, 2) }}</td>
                    </tr>

                    {{-- Gastos administrativos y operativos del periodo --}}
                    <tr>
                        <td>(-) Gastos de Operación</td>
                        <td class="text-end text-danger">(${{ number_format($gastosOperacion, 2) }})</td>
                    </tr>
                </tbody>
                <tfoot>
                    {{-- Resultado final del ejercicio: Utilidad o Pérdida Neta --}}
                    <tr class="fw-bold" style="background: var(--amarillo-suave); color: var(--vino);">
                        <td>(=) {{ $utilidadNeta >= 0 ? 'UTILIDAD NETA DEL PERIODO' : 'PÉRDIDA NETA DEL PERIODO' }}</td>
                        <td class="text-end">${{ number_format($utilidadNeta, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            {{-- Indicador visual rápido de rentabilidad --}}
            <div class="mt-3 text-end">
                @if ($utilidadNeta >= 0)
                    <span class="badge bg-success"><i class="bi bi-graph-up-arrow"></i> Ejercicio con utilidad positiva</span>
                @else
                    <span class="badge bg-danger"><i class="bi bi-graph-down-arrow"></i> Ejercicio con pérdida neta</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection