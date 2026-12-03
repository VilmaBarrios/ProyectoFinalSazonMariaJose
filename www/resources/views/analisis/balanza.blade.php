@extends('layouts.app')
@section('title', 'Balanza de Comprobación')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Balanza de Comprobación</h1>
        <a href="{{ route('analisis.mayor') }}" class="btn btn-outline-secondary">
            <i class="bi bi-grid-3x3"></i> Ver libro mayor
        </a>
    </div>

    @include('analisis.partials.filtro', ['ruta' => 'analisis.balanza'])

    {{-- Aviso de si cuadra o no --}}
    @if ($balanza['cuadra'])
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> La balanza cuadra: Σ Debe = Σ Haber</div>
    @else
        <div class="alert alert-danger"><i class="bi bi-x-circle"></i> La balanza NO cuadra, revisa las partidas</div>
    @endif

    <div class="card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th rowspan="2">Código</th>
                        <th rowspan="2">Cuenta</th>
                        <th colspan="2" class="text-center">Sumas</th>
                        <th colspan="2" class="text-center">Saldos</th>
                    </tr>
                    <tr>
                        <th class="text-end">Debe</th>
                        <th class="text-end">Haber</th>
                        <th class="text-end">Deudor</th>
                        <th class="text-end">Acreedor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($balanza['filas'] as $f)
                        <tr>
                            <td><span class="badge badge-codigo">{{ $f['codigo'] }}</span></td>
                            <td>{{ $f['nombre'] }}</td>
                            <td class="text-end">${{ number_format($f['debe'], 2) }}</td>
                            <td class="text-end">${{ number_format($f['haber'], 2) }}</td>
                            <td class="text-end">{{ $f['deudor'] ? '$'.number_format($f['deudor'], 2) : '' }}</td>
                            <td class="text-end">{{ $f['acreedor'] ? '$'.number_format($f['acreedor'], 2) : '' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No hay movimientos en estas fechas.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2">TOTALES</td>
                        <td class="text-end">${{ number_format($balanza['total_debe'], 2) }}</td>
                        <td class="text-end">${{ number_format($balanza['total_haber'], 2) }}</td>
                        <td class="text-end">${{ number_format($balanza['total_deudor'], 2) }}</td>
                        <td class="text-end">${{ number_format($balanza['total_acreedor'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection