@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="mb-4 text-2xl font-bold">Balanza de Comprobación</h1>

    @include('Analisis.Partials.filtro', ['ruta' => 'analisis.balanza'])

    {{-- Aviso de si cuadra o no --}}
    @if ($balanza['cuadra'])
        <p class="mb-4 rounded bg-green-100 px-4 py-2 font-semibold text-green-800">✔ La balanza cuadra</p>
    @else
        <p class="mb-4 rounded bg-red-100 px-4 py-2 font-semibold text-red-800">✘ La balanza NO cuadra</p>
    @endif

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1" rowspan="2">Código</th>
                <th class="border px-2 py-1" rowspan="2">Cuenta</th>
                <th class="border px-2 py-1" colspan="2">Sumas</th>
                <th class="border px-2 py-1" colspan="2">Saldos</th>
            </tr>
            <tr>
                <th class="border px-2 py-1">Debe</th>
                <th class="border px-2 py-1">Haber</th>
                <th class="border px-2 py-1">Deudor</th>
                <th class="border px-2 py-1">Acreedor</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($balanza['filas'] as $f)
                <tr>
                    <td class="border px-2 py-1">{{ $f['codigo'] }}</td>
                    <td class="border px-2 py-1">{{ $f['nombre'] }}</td>
                    <td class="border px-2 py-1 text-right">${{ number_format($f['debe'], 2) }}</td>
                    <td class="border px-2 py-1 text-right">${{ number_format($f['haber'], 2) }}</td>
                    <td class="border px-2 py-1 text-right">{{ $f['deudor'] ? '$'.number_format($f['deudor'], 2) : '' }}</td>
                    <td class="border px-2 py-1 text-right">{{ $f['acreedor'] ? '$'.number_format($f['acreedor'], 2) : '' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="border px-2 py-3 text-center text-gray-500">No hay movimientos en estas fechas.</td></tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-100 font-bold">
            <tr>
                <td class="border px-2 py-1" colspan="2">TOTALES</td>
                <td class="border px-2 py-1 text-right">${{ number_format($balanza['total_debe'], 2) }}</td>
                <td class="border px-2 py-1 text-right">${{ number_format($balanza['total_haber'], 2) }}</td>
                <td class="border px-2 py-1 text-right">${{ number_format($balanza['total_deudor'], 2) }}</td>
                <td class="border px-2 py-1 text-right">${{ number_format($balanza['total_acreedor'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection