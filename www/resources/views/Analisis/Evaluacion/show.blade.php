@extends('layouts.app')

@php
    // Nombre que se muestra para cada dato
    $etiquetas = [
        'inversion' => 'Inversión inicial',
        'ingresos'  => 'Ingresos anuales',
        'costos'    => 'Costos anuales de operación',
        'rescate'   => 'Valor de rescate',
        'vida'      => 'Vida útil (años)',
        'impuesto'  => 'Tasa de impuesto',
    ];
    $dinero = fn ($v) => is_numeric($v) ? '$' . number_format($v, 2) : 'N/D';
    $pct    = fn ($v) => is_numeric($v) ? number_format($v * 100, 2) . ' %' : 'N/D';
@endphp

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <a href="{{ route('analisis.evaluacion', ['tmar' => $tmar]) }}" class="text-sm underline">← Volver a la comparación</a>
    <h1 class="mb-4 mt-2 text-2xl font-bold">{{ $alternativa->name }}</h1>

    {{-- Datos de la alternativa y de dónde salieron --}}
    <h2 class="mb-2 text-lg font-semibold">Datos y evidencia</h2>
    <table class="mb-6 w-full border text-sm">
        @foreach ($campos as $clave => $columna)
            <tr>
                <td class="border px-2 py-1">{{ $etiquetas[$clave] }}</td>
                <td class="border px-2 py-1 text-right">
                    @if ($clave === 'vida')
                        {{ $alternativa->$columna }}
                    @elseif ($clave === 'impuesto')
                        {{ $pct($alternativa->$columna) }}
                    @else
                        {{ $dinero($alternativa->$columna) }}
                    @endif
                </td>
                <td class="border px-2 py-1"><x-fuente :model="$alternativa" :field="$columna" /></td>
            </tr>
        @endforeach
    </table>

    {{-- Resultados --}}
    <h2 class="mb-2 text-lg font-semibold">Indicadores (TMAR {{ $tmar }} %)</h2>
    <div class="mb-6 grid grid-cols-2 gap-3 text-sm md:grid-cols-5">
        <div class="rounded border p-3"><p class="text-gray-500">VPN</p><p class="font-bold">{{ $dinero($datos['vpn']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">TIR</p><p class="font-bold">{{ $pct($datos['tir']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">CAUE</p><p class="font-bold">{{ $dinero($datos['caue']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">B/C</p><p class="font-bold">{{ is_numeric($datos['bc']) ? number_format($datos['bc'], 4) : 'N/D' }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">VAE</p><p class="font-bold">{{ $dinero($datos['vae']) }}</p></div>
    </div>

    {{-- Los 3 métodos de depreciación --}}
    <h2 class="mb-2 text-lg font-semibold">Depreciación</h2>
    @foreach ($datos['depreciacion'] as $metodo => $tabla)
        <h3 class="mb-1 mt-4 font-medium">{{ $metodo }}</h3>
        @include('Analisis.Partials.tabla', ['datos' => $tabla])
    @endforeach

    {{-- Cómo queda después de pagar impuestos --}}
    <h2 class="mb-2 mt-6 text-lg font-semibold">Análisis después de impuestos</h2>
    @include('Analisis.Partials.tabla', ['datos' => $datos['impuestos']])
</div>
@endsection