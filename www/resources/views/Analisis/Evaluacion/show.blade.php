@extends('layouts.app')

@php
    // Campos de entrada con su etiqueta (cambiar si tus columnas se llaman distinto)
    $campos = [
        'initial_cost'  => 'Inversión inicial',
        'annual_income' => 'Ingresos anuales',
        'annual_cost'   => 'Costos anuales',
        'salvage_value' => 'Valor de rescate',
        'useful_life'   => 'Vida útil (años)',
    ];
    $dinero = fn ($v) => is_numeric($v) ? '$' . number_format($v, 2) : 'N/D';
    $pct    = fn ($v) => is_numeric($v) ? number_format($v * 100, 2) . ' %' : 'N/D';
@endphp

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <a href="{{ route('analisis.evaluacion', ['tmar' => $tmar]) }}" class="text-sm underline">← Volver a la comparación</a>
    <h1 class="mb-4 mt-2 text-2xl font-bold">{{ $alternativa->name }}</h1>

    {{-- Datos de entrada con trazabilidad --}}
    <h2 class="mb-2 text-lg font-semibold">Datos y evidencia</h2>
    <table class="mb-6 w-full border text-sm">
        @foreach ($campos as $campo => $etiqueta)
            <tr>
                <td class="border px-2 py-1">{{ $etiqueta }}</td>
                <td class="border px-2 py-1 text-right">
                    {{ $campo === 'useful_life' ? $alternativa->$campo : $dinero($alternativa->$campo) }}
                </td>
                <td class="border px-2 py-1"><x-fuente :model="$alternativa" :field="$campo" /></td>
            </tr>
        @endforeach
    </table>

    {{-- Indicadores --}}
    <h2 class="mb-2 text-lg font-semibold">Indicadores (TMAR {{ $tmar }} %)</h2>
    <div class="mb-6 grid grid-cols-2 gap-3 text-sm md:grid-cols-5">
        <div class="rounded border p-3"><p class="text-gray-500">VPN</p><p class="font-bold">{{ $dinero($datos['vpn']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">TIR</p><p class="font-bold">{{ $pct($datos['tir']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">CAUE</p><p class="font-bold">{{ $dinero($datos['caue']) }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">B/C</p><p class="font-bold">{{ is_numeric($datos['bc']) ? number_format($datos['bc'], 4) : 'N/D' }}</p></div>
        <div class="rounded border p-3"><p class="text-gray-500">VAE</p><p class="font-bold">{{ $dinero($datos['vae']) }}</p></div>
    </div>

    {{-- Cuadros de depreciación (3 métodos) --}}
    <h2 class="mb-2 text-lg font-semibold">Depreciación</h2>
    @foreach ($datos['depreciacion'] as $metodo => $tabla)
        <h3 class="mb-1 mt-4 font-medium">{{ $metodo }}</h3>
        @include('analisis.partials.tabla', ['datos' => $tabla])
    @endforeach

    {{-- Análisis después de impuestos --}}
    <h2 class="mb-2 mt-6 text-lg font-semibold">Análisis después de impuestos</h2>
    @include('analisis.partials.tabla', ['datos' => $datos['impuestos']])
</div>
@endsection
