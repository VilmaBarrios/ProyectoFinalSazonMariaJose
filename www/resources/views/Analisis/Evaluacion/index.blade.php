@extends('layouts.app')

@php
    // Formatos rápidos
    $dinero = fn ($v) => is_numeric($v) ? '$' . number_format($v, 2) : 'N/D';
    $pct    = fn ($v) => is_numeric($v) ? number_format($v * 100, 2) . ' %' : 'N/D';
    $num    = fn ($v) => is_numeric($v) ? number_format($v, 4) : 'N/D';
@endphp

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <h1 class="mb-4 text-2xl font-bold">Evaluación de Inversión</h1>

    @if ($alternativas->count() < 2)
        <p class="rounded bg-yellow-100 px-4 py-2">Se necesitan al menos 2 alternativas registradas.</p>
    @else
        {{-- Selección de alternativas y TMAR --}}
        <form method="GET" action="{{ route('analisis.evaluacion') }}" class="mb-6 flex flex-wrap items-end gap-3">
            @foreach (['a' => 'Alternativa A', 'b' => 'Alternativa B'] as $campo => $etiqueta)
                <div>
                    <label class="block text-sm font-medium">{{ $etiqueta }}</label>
                    <select name="{{ $campo }}" class="rounded border px-2 py-1">
                        @foreach ($alternativas as $alt)
                            <option value="{{ $alt->id }}" @selected($resultado[$campo]['modelo']->id === $alt->id)>{{ $alt->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div>
                <label class="block text-sm font-medium">TMAR (%)</label>
                <input type="number" step="0.01" name="tmar" value="{{ $tmar }}" class="w-24 rounded border px-2 py-1">
            </div>
            <button class="rounded bg-blue-600 px-4 py-1.5 text-white">Calcular</button>
        </form>

        @php($a = $resultado['a'])
        @php($b = $resultado['b'])

        {{-- Cuadro comparativo --}}
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 py-1 text-left">Indicador (TMAR {{ $tmar }} %)</th>
                    <th class="border px-2 py-1">A: {{ $a['modelo']->name }}</th>
                    <th class="border px-2 py-1">B: {{ $b['modelo']->name }}</th>
                </tr>
            </thead>
            <tbody>
                <tr><td class="border px-2 py-1">VPN</td><td class="border px-2 py-1 text-right">{{ $dinero($a['vpn']) }}</td><td class="border px-2 py-1 text-right">{{ $dinero($b['vpn']) }}</td></tr>
                <tr><td class="border px-2 py-1">TIR</td><td class="border px-2 py-1 text-right">{{ $pct($a['tir']) }}</td><td class="border px-2 py-1 text-right">{{ $pct($b['tir']) }}</td></tr>
                <tr><td class="border px-2 py-1">CAUE</td><td class="border px-2 py-1 text-right">{{ $dinero($a['caue']) }}</td><td class="border px-2 py-1 text-right">{{ $dinero($b['caue']) }}</td></tr>
                <tr><td class="border px-2 py-1">Relación B/C</td><td class="border px-2 py-1 text-right">{{ $num($a['bc']) }}</td><td class="border px-2 py-1 text-right">{{ $num($b['bc']) }}</td></tr>
                <tr><td class="border px-2 py-1">VAE</td><td class="border px-2 py-1 text-right">{{ $dinero($a['vae']) }}</td><td class="border px-2 py-1 text-right">{{ $dinero($b['vae']) }}</td></tr>
                <tr class="bg-gray-50"><td class="border px-2 py-1">TIR incremental (A − B)</td><td class="border px-2 py-1 text-center" colspan="2">{{ $pct($resultado['tir_incremental']) }}</td></tr>
            </tbody>
        </table>

        {{-- Recomendación --}}
        <div class="mt-4 rounded bg-green-100 px-4 py-3">
            <strong>Recomendada:</strong> {{ $resultado['recomendada']->name }}
            <span class="text-sm text-gray-700">(mayor VPN a la TMAR de {{ $tmar }} %)</span>
        </div>

        {{-- Enlaces al detalle --}}
        <div class="mt-4 flex gap-4 text-sm">
            @foreach ([$a, $b] as $x)
                <a class="underline" href="{{ route('analisis.evaluacion.show', ['alternativa' => $x['modelo'], 'tmar' => $tmar]) }}">
                    Ver detalle de {{ $x['modelo']->name }} →
                </a>
            @endforeach
            <a class="ml-auto underline" target="_blank"
               href="{{ route('analisis.evaluacion.json', ['a' => $a['modelo']->id, 'b' => $b['modelo']->id, 'tmar' => $tmar]) }}">JSON</a>
        </div>
    @endif
</div>
@endsection
