@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl p-6">
    <h1 class="mb-4 text-2xl font-bold">Estado de Costo de Producción</h1>

    @include('Analisis.Partials.filtro', ['ruta' => 'analisis.costos'])

    <table class="w-full border text-sm">
        @foreach ($costos['elementos'] as $clave => $el)
            {{-- Título de cada elemento: MPD, MOD y CIF --}}
            <tr class="bg-gray-100 font-semibold">
                <td class="border px-2 py-1" colspan="2">{{ $clave }} — {{ $el['nombre'] }}</td>
            </tr>
            @forelse ($el['detalle'] as $d)
                <tr>
                    <td class="border px-2 py-1 pl-6">{{ $d['codigo'] }} {{ $d['nombre'] }}</td>
                    <td class="border px-2 py-1 text-right">${{ number_format($d['monto'], 2) }}</td>
                </tr>
            @empty
                <tr><td class="border px-2 py-1 pl-6 text-gray-500" colspan="2">Sin movimientos</td></tr>
            @endforelse
            <tr class="font-semibold">
                <td class="border px-2 py-1 text-right">Subtotal {{ $clave }}</td>
                <td class="border px-2 py-1 text-right">${{ number_format($el['subtotal'], 2) }}</td>
            </tr>
        @endforeach

        <tr class="bg-blue-50 text-base font-bold">
            <td class="border px-2 py-2">COSTO TOTAL DE PRODUCCIÓN</td>
            <td class="border px-2 py-2 text-right">${{ number_format($costos['costo_total'], 2) }}</td>
        </tr>
    </table>
</div>
@endsection