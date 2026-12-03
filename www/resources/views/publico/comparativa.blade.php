{{-- Hereda la plantilla del sitio público --}}
@extends('layouts.publico')

@section('title', 'Equipo Nuevo vs. Usado')

@section('content')
{{-- Encabezado de la sección de evaluación económica --}}
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Comparativa de Inversión: Equipo Nuevo vs. Usado</h1>
    <p class="text-secondary mb-0">Evaluación económica bajo criterios de Ingeniería Económica.</p>
</div>

{{-- Valida si ocurrió algún error de cálculo o si aún no existen al menos 2 alternativas --}}
@if ($error)
    <div class="alert alert-warning">{{ $error }}</div>
@elseif (! $resultado)
    <div class="alert alert-info">Se requieren al menos dos alternativas registradas para mostrar la comparativa.</div>
@else
    {{-- Alerta destacada con la alternativa recomendada automáticamente por EconomicService --}}
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-award-fill fs-4"></i>
        <div>
            <strong>Alternativa Recomendada: {{ $resultado['recomendada'] }}</strong>
            <span class="ms-2 small">(Horizonte de evaluación MCM: {{ $resultado['horizonte'] }} años · TMAR: {{ number_format($resultado['tmar'] * 100, 2) }}%)</span>
        </div>
    </div>

    {{-- Tabla comparativa lado a lado de los parámetros e indicadores financieros --}}
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Indicador Económico</th>
                        {{-- Genera una columna por cada alternativa evaluada --}}
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <th class="text-end">
                                <span class="badge bg-dark me-1">{{ $ev['code'] }}</span>
                                {{ $ev['name'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{-- Parámetros base de cada alternativa --}}
                    <tr>
                        <td class="fw-semibold">Inversión Inicial ($)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">${{ number_format($ev['parametros']['initial_cost'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">Vida Útil (años)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">{{ $ev['parametros']['useful_life'] }} años</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">Valor de Salvamento ($)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">${{ number_format($ev['parametros']['salvage_value'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">Flujo Neto Anual ($)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">${{ number_format($ev['flujo_neto_anual'], 2) }}</td>
                        @endforeach
                    </tr>

                    {{-- Indicadores de evaluación financiera --}}
                    <tr>
                        <td class="fw-semibold">VPN (Vida individual)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end fw-semibold">${{ number_format($ev['vpn'], 2) }}</td>
                        @endforeach
                    </tr>
                    {{-- VPN calculado sobre el Mínimo Común Múltiplo (MCM) para vidas útiles distintas --}}
                    <tr>
                        <td class="fw-semibold">VPN (Horizonte común {{ $resultado['horizonte'] }} años)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end fw-bold" style="color: var(--vino)">${{ number_format($ev['vpn_horizonte'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">TIR (%)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">{{ $ev['tir'] !== null ? number_format($ev['tir'] * 100, 2).' %' : 'N/A' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">CAUE ($/año)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">${{ number_format($ev['caue'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-semibold">Relación Beneficio / Costo (B/C)</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">{{ number_format($ev['bc']['razon'], 4) }}</td>
                        @endforeach
                    </tr>

                    {{-- Dictamen final de viabilidad económica --}}
                    <tr>
                        <td class="fw-semibold">Viabilidad</td>
                        @foreach ($resultado['evaluaciones'] as $ev)
                            <td class="text-end">
                                @if ($ev['viable'])
                                    <span class="badge bg-success">Viable</span>
                                @else
                                    <span class="badge bg-danger">No viable</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection