{{-- Hereda la plantilla principal del panel administrativo (menú lateral, barra superior y estilos) --}}
@extends('layouts.app')

{{-- Define el título de la pestaña del navegador y el encabezado de la barra superior --}}
@section('title', 'Balance General')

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
        <h1 class="h4 mb-0">Balance General Final</h1>
        <small class="text-secondary">Estado de Situación Financiera · Expresado en dólares ($)</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-imprimir">
        <i class="bi bi-printer"></i> Imprimir balance
    </button>
</div>

{{-- Contenedor principal del estado financiero en formato de tarjeta --}}
<div class="card p-4">
    {{-- Encabezado formal del reporte contable --}}
    <div class="text-center mb-4">
        <h5 class="fw-bold mb-0" style="color: var(--vino)">COMEDOR "EL SAZÓN DE MARÍA JOSÉ"</h5>
        <div class="fw-semibold">Balance General</div>
    </div>

    <div class="row g-4">
        {{-- COLUMNA IZQUIERDA: Listado de cuentas de Activo --}}
        <div class="col-lg-6">
            <h6 class="fw-bold text-uppercase" style="color: var(--vino)">Activos</h6>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cuenta</th>
                        <th class="text-end">Saldo ($)</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Itera sobre las cuentas de activo enviadas desde EstadosFinancierosController --}}
                    @forelse ($activos as $a)
                        <tr>
                            <td>{{ $a['code'] }}</td>
                            <td>{{ $a['name'] }}</td>
                            <td class="text-end">${{ number_format($a['saldo'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Sin movimientos de activo</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    {{-- Fila final con la suma total de todos los activos --}}
                    <tr class="fw-bold" style="background: var(--amarillo-suave); color: var(--vino);">
                        <td colspan="2">TOTAL ACTIVOS</td>
                        <td class="text-end">${{ number_format($totalActivos, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- COLUMNA DERECHA: Cuentas de Pasivo y Patrimonio --}}
        <div class="col-lg-6">
            {{-- Subtabla de Pasivos (obligaciones y deudas del comedor) --}}
            <h6 class="fw-bold text-uppercase" style="color: var(--vino)">Pasivos</h6>
            <table class="table table-sm table-bordered mb-3">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cuenta</th>
                        <th class="text-end">Saldo ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pasivos as $p)
                        <tr>
                            <td>{{ $p['code'] }}</td>
                            <td>{{ $p['name'] }}</td>
                            <td class="text-end">${{ number_format($p['saldo'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Sin obligaciones pendientes</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light fw-semibold">
                        <td colspan="2">Total Pasivos</td>
                        <td class="text-end">${{ number_format($totalPasivos, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            {{-- Subtabla de Patrimonio (capital inicial más la utilidad neta del ejercicio) --}}
            <h6 class="fw-bold text-uppercase" style="color: var(--vino)">Patrimonio</h6>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cuenta</th>
                        <th class="text-end">Saldo ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patrimonio as $pat)
                        <tr>
                            <td>{{ $pat['code'] }}</td>
                            <td>{{ $pat['name'] }}</td>
                            <td class="text-end">${{ number_format($pat['saldo'], 2) }}</td>
                        </tr>
                    @endforeach
                    {{-- Integra automáticamente la Utilidad Neta proveniente del Estado de Resultados --}}
                    <tr>
                        <td>—</td>
                        <td class="fw-semibold">Utilidad Neta del Periodo</td>
                        <td class="text-end fw-semibold">${{ number_format($utilidadNeta, 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-semibold">
                        <td colspan="2">Total Patrimonio</td>
                        <td class="text-end">${{ number_format($totalPatrimonio, 2) }}</td>
                    </tr>
                    {{-- Suma consolidada de Pasivo + Patrimonio para validar la ecuación contable --}}
                    <tr class="fw-bold" style="background: var(--amarillo-suave); color: var(--vino);">
                        <td colspan="2">TOTAL PASIVO + PATRIMONIO</td>
                        <td class="text-end">${{ number_format($totalPasivoMasPatrimonio, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Insignia de control que verifica si Activo = Pasivo + Patrimonio --}}
    <div class="mt-3 text-end">
        @if ($cuadrado)
            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Ecuación Contable Cuadrada (A = P + C)</span>
        @else
            <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle"></i> Diferencia pendiente de asientos de cierre</span>
        @endif
    </div>
</div>
@endsection