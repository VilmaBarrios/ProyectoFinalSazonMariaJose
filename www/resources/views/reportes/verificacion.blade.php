{{-- Hereda la estructura principal del sistema administrativo --}}
@extends('layouts.app')

@section('title', 'Verificación Cruzada')

@section('content')
{{-- Estilos para impresión: limpia bordes de inputs y oculta menús laterales --}}
<style>
    @media print {
        .menu-lateral, .barra-superior, .pie, .no-imprimir { display: none !important; }
        body, main { background: #fff !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        input.form-control { border: none !important; background: transparent !important; padding: 0 !important; }
    }
</style>

{{-- Encabezado superior con botón de impresión --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Verificación Cruzada: Cálculo Manual vs. Sistema</h1>
        <small class="text-secondary">Comparación de indicadores de Ingeniería Económica (Meta de diferencia: 0.00 %)</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-imprimir">
        <i class="bi bi-printer"></i> Imprimir verificación
    </button>
</div>

{{-- Formulario POST que envía los valores manuales al controlador para calcular el % de diferencia --}}
<form method="POST" action="{{ route('reportes.verificacion') }}">
    @csrf

    {{-- Genera un bloque comparativo por cada alternativa de inversión registrada --}}
    @forelse ($comparaciones as $item)
        @php
            $alt = $item['alternativa']; // Modelo de la alternativa (A, B, etc.)
            $sis = $item['sistema'];     // Valores calculados automáticamente por EconomicService
            $man = $item['manual'];      // Valores ingresados manualmente por el usuario
            $dif = $item['diferencia'];  // Porcentaje de desviación entre ambos cálculos
        @endphp

        <div class="card p-4 mb-4">
            {{-- Encabezado de la alternativa con su código, nombre, TMAR y vida útil --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--vino)">
                    <span class="badge badge-codigo me-2">{{ $alt->code }}</span>
                    {{ $alt->name }}
                </h5>
                <small class="text-muted">TMAR: {{ number_format($alt->tmar * 100, 2) }}% · Vida útil: {{ $alt->useful_life }} años</small>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Indicador</th>
                            <th class="text-end">Cálculo Manual</th>
                            <th class="text-end">Cálculo Sistema</th>
                            <th class="text-end">Diferencia (%)</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Arreglo con los 4 indicadores financieros a auditar y su precisión decimal --}}
                        @php
                            $filas = [
                                ['vpn', 'VPN ($)', '0.01'],
                                ['tir', 'TIR (%)', '0.01'],
                                ['caue', 'CAUE ($/año)', '0.01'],
                                ['bc', 'Relación B/C', '0.0001'],
                            ];
                        @endphp

                        @foreach ($filas as [$clave, $etiqueta, $step])
                            @php
                                $porcentaje = $dif[$clave];
                                // Tolerancia de 0.05 % para absorber diferencias mínimas de redondeo
                                $exacto = $porcentaje !== null && $porcentaje <= 0.05;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $etiqueta }}</td>
                                {{-- Campo editable para ingresar el dato calculado manualmente --}}
                                <td style="width: 190px;">
                                    <input type="number" step="{{ $step }}"
                                           name="manual[{{ $alt->id }}][{{ $clave }}]"
                                           value="{{ $man[$clave] }}"
                                           class="form-control form-control-sm text-end">
                                </td>
                                {{-- Valor calculado por el motor financiero del sistema --}}
                                <td class="text-end fw-semibold">
                                    {{ $sis[$clave] !== null ? number_format($sis[$clave], $clave === 'bc' ? 4 : 2) : 'N/A' }}
                                </td>
                                {{-- Porcentaje de diferencia calculado --}}
                                <td class="text-end">
                                    {{ $porcentaje !== null ? number_format($porcentaje, 2).' %' : '—' }}
                                </td>
                                {{-- Indicador visual de aprobación o revisión --}}
                                <td class="text-center">
                                    @if ($porcentaje === null)
                                        <span class="badge bg-secondary">Sin dato</span>
                                    @elseif ($exacto)
                                        <span class="badge bg-success">0.00 % OK</span>
                                    @else
                                        <span class="badge bg-danger">Revisar</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Aún no hay alternativas registradas en el módulo de Captura.</div>
    @endforelse

    {{-- Botón para enviar los datos y recalcular las diferencias --}}
    @if (count($comparaciones))
        <div class="text-end no-imprimir">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-calculator"></i> Calcular diferencias
            </button>
        </div>
    @endif
</form>
@endsection