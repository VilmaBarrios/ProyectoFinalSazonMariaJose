@extends('layouts.app')
@section('title', 'Detalle de la alternativa '.$alternativa->code)

@php
    // Nombre que se muestra para cada dato
    $etiquetas = [
        'inversion' => 'Inversión inicial',
        'ingresos'  => 'Ingreso anual',
        'costos'    => 'Costo de operación anual',
        'rescate'   => 'Valor de salvamento',
        'vida'      => 'Vida útil',
        'impuesto'  => 'Tasa de impuesto',
    ];
    $dinero = fn ($v) => is_numeric($v) ? '$' . number_format($v, 2) : 'N/D';
    $pct    = fn ($v) => is_numeric($v) ? number_format($v * 100, 2) . ' %' : 'N/D';
@endphp

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">
            <span class="badge text-bg-warning">{{ $alternativa->code }}</span> {{ $alternativa->name }}
        </h1>
        <a href="{{ route('analisis.evaluacion', ['tmar' => $tmar]) }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    {{-- Resultados --}}
    <div class="row g-3 mb-3">
        @foreach ([
            'VPN'  => $dinero($datos['vpn']),
            'TIR'  => $pct($datos['tir']),
            'CAUE' => $dinero($datos['caue']),
            'B/C'  => is_numeric($datos['bc']) ? number_format($datos['bc'], 4) : 'N/D',
            'VAE'  => $dinero($datos['vae']),
        ] as $indicador => $valor)
            <div class="col-6 col-md">
                <div class="card tarjeta-resumen h-100">
                    <div class="card-body py-2">
                        <small class="text-secondary">{{ $indicador }}</small>
                        <div class="fw-bold fs-5" style="color: var(--vino)">{{ $valor }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="small text-secondary mb-3">Calculado con TMAR de {{ $tmar }} %</p>

    {{-- Datos de la alternativa y de dónde salieron --}}
    <h2 class="h5 mb-2" style="color: var(--vino)">Datos y evidencia</h2>
    <div class="card p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dato</th>
                        <th class="text-end">Valor</th>
                        <th>Evidencia de respaldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($campos as $clave => $columna)
                        <tr>
                            <td>{{ $etiquetas[$clave] }}</td>
                            <td class="text-end fw-semibold">
                                @if ($clave === 'vida')
                                    {{ $alternativa->$columna }} años
                                @elseif ($clave === 'impuesto')
                                    {{ $pct($alternativa->$columna) }}
                                @else
                                    {{ $dinero($alternativa->$columna) }}
                                @endif
                            </td>
                            <td><x-fuente :model="$alternativa" :field="$columna" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Los 3 métodos de depreciación --}}
    <h2 class="h5 mb-2" style="color: var(--vino)">Depreciación</h2>
    <div class="row g-3 mb-4">
        @foreach ($datos['depreciacion'] as $metodo => $tabla)
            <div class="col-lg-4">
                <div class="small fw-semibold mb-1">{{ $metodo }}</div>
                @include('analisis.partials.tabla', ['datos' => $tabla])
            </div>
        @endforeach
    </div>

    {{-- Cómo queda después de pagar impuestos --}}
    <h2 class="h5 mb-2" style="color: var(--vino)">Análisis después de impuestos</h2>
    @include('analisis.partials.tabla', ['datos' => $datos['impuestos']])
@endsection