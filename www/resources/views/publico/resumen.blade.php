{{-- Hereda la barra de navegación y el pie de página del portal público --}}
@extends('layouts.publico')

{{-- Define el título de la pestaña del navegador --}}
@section('title', 'Resumen Financiero')

@section('content')
{{-- Encabezado descriptivo de la sección --}}
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Resumen Financiero del Comedor</h1>
    <p class="text-secondary mb-0">Síntesis de resultados operativos y situación patrimonial.</p>
</div>

{{-- Fila de 4 tarjetas KPI que destacan las cifras principales del ejercicio --}}
<div class="row g-3 mb-4">
    {{-- Tarjeta 1: Ventas Totales --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-4" style="border-color: var(--vino) !important;">
            <small class="text-secondary">Ventas Totales</small>
            <div class="fs-4 fw-bold" style="color: var(--vino)">${{ number_format($ventas, 2) }}</div>
        </div>
    </div>

    {{-- Tarjeta 2: Costo de Producción --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-4" style="border-color: var(--naranja) !important;">
            <small class="text-secondary">Costo de Producción</small>
            <div class="fs-4 fw-bold text-dark">${{ number_format($costos, 2) }}</div>
        </div>
    </div>

    {{-- Tarjeta 3: Gastos de Operación --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-4" style="border-color: var(--rojo) !important;">
            <small class="text-secondary">Gastos de Operación</small>
            <div class="fs-4 fw-bold text-dark">${{ number_format($gastos, 2) }}</div>
        </div>
    </div>

    {{-- Tarjeta 4: Utilidad Neta Final --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-4 border-success">
            <small class="text-secondary">Utilidad Neta</small>
            <div class="fs-4 fw-bold text-success">${{ number_format($utilidadNeta, 2) }}</div>
        </div>
    </div>
</div>

{{-- Dos columnas paralelas con el resumen de Resultados y Posición Patrimonial --}}
<div class="row g-4">
    {{-- Columna izquierda: Resumen del Estado de Resultados --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Estructura de Resultados</h5>
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <td>Ingresos por ventas</td>
                        <td class="text-end fw-semibold">${{ number_format($ventas, 2) }}</td>
                    </tr>
                    <tr>
                        <td>(-) Costo de producción</td>
                        <td class="text-end">(${{ number_format($costos, 2) }})</td>
                    </tr>
                    <tr>
                        <td>(-) Gastos de operación</td>
                        <td class="text-end">(${{ number_format($gastos, 2) }})</td>
                    </tr>
                    {{-- Fila destacada con el resultado neto final --}}
                    <tr class="fw-bold" style="background: var(--amarillo-suave); color: var(--vino);">
                        <td>Utilidad Neta del Periodo</td>
                        <td class="text-end">${{ number_format($utilidadNeta, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Columna derecha: Resumen del Balance General --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Posición Patrimonial</h5>
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <td>Total Activos</td>
                        <td class="text-end fw-semibold">${{ number_format($activos, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Total Pasivos</td>
                        <td class="text-end">${{ number_format($pasivos, 2) }}</td>
                    </tr>
                    {{-- Suma el capital base más la utilidad neta generada en el periodo --}}
                    <tr class="fw-bold" style="background: var(--amarillo-suave); color: var(--vino);">
                        <td>Patrimonio Total (incluye utilidad)</td>
                        <td class="text-end">${{ number_format($patrimonio + $utilidadNeta, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection