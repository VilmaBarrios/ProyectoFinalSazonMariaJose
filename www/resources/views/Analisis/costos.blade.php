@extends('layouts.app')
@section('title', 'Estado de Costo de Producción')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Estado de Costo de Producción</h1>
    </div>

    @include('Analisis.Partials.filtro', ['ruta' => 'analisis.costos'])

    <div class="card p-0 overflow-hidden" style="max-width: 760px">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="text-end">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($costos['elementos'] as $clave => $el)
                        {{-- Título de cada elemento: MPD, MOD y CIF --}}
                        <tr class="table-light fw-semibold">
                            <td colspan="2"><span class="badge badge-codigo">{{ $clave }}</span> {{ $el['nombre'] }}</td>
                        </tr>
                        @forelse ($el['detalle'] as $d)
                            <tr>
                                <td class="ps-4">{{ $d['codigo'] }} · {{ $d['nombre'] }}</td>
                                <td class="text-end">${{ number_format($d['monto'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="ps-4 text-secondary">Sin movimientos</td></tr>
                        @endforelse
                        <tr class="fw-semibold">
                            <td class="text-end">Subtotal {{ $clave }}</td>
                            <td class="text-end">${{ number_format($el['subtotal'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold fs-6">
                        <td style="color: var(--vino)">COSTO TOTAL DE PRODUCCIÓN</td>
                        <td class="text-end" style="color: var(--vino)">${{ number_format($costos['costo_total'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection