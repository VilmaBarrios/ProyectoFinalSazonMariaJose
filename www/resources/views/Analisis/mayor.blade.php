@extends('layouts.app')
@section('title', 'Libro Mayor')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Libro Mayor (Cuentas T)</h1>
        <a href="{{ route('analisis.balanza') }}" class="btn btn-outline-secondary">
            <i class="bi bi-scale"></i> Ver balanza
        </a>
    </div>

    @include('Analisis.Partials.filtro', ['ruta' => 'analisis.mayor'])

    @if ($cuentas->isEmpty())
        <div class="card p-4 text-center text-secondary">No hay movimientos en estas fechas.</div>
    @endif

    <div class="row g-3">
        @foreach ($cuentas as $c)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    {{-- Nombre de la cuenta arriba de la T --}}
                    <div class="card-header bg-transparent text-center fw-semibold border-bottom border-2 border-dark">
                        <span class="badge badge-codigo">{{ $c['codigo'] }}</span>
                        <span style="color: var(--vino)">{{ $c['nombre'] }}</span>
                    </div>

                    <div class="card-body p-0 small">
                        <div class="row g-0">
                            {{-- Lado del debe --}}
                            <div class="col-6 p-2 border-end border-2 border-dark">
                                <div class="text-center fw-bold text-secondary mb-1">DEBE</div>
                                @foreach ($c['cargos'] as $m)
                                    <div class="d-flex justify-content-between" title="{{ $m['concepto'] }}">
                                        <span class="text-secondary">#{{ $m['asiento'] }}</span>
                                        <span>${{ number_format($m['monto'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                            {{-- Lado del haber --}}
                            <div class="col-6 p-2">
                                <div class="text-center fw-bold text-secondary mb-1">HABER</div>
                                @foreach ($c['abonos'] as $m)
                                    <div class="d-flex justify-content-between" title="{{ $m['concepto'] }}">
                                        <span class="text-secondary">#{{ $m['asiento'] }}</span>
                                        <span>${{ number_format($m['monto'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Totales --}}
                        <div class="row g-0 fw-semibold border-top">
                            <div class="col-6 p-2 text-end border-end border-2 border-dark">${{ number_format($c['total_debe'], 2) }}</div>
                            <div class="col-6 p-2 text-end">${{ number_format($c['total_haber'], 2) }}</div>
                        </div>
                    </div>

                    {{-- Saldo según la naturaleza --}}
                    <div class="card-footer bg-transparent d-flex justify-content-between small">
                        <span class="text-secondary">Saldo {{ strtolower($c['naturaleza']) }}</span>
                        <strong class="{{ $c['saldo'] < 0 ? 'text-danger' : '' }}">${{ number_format($c['saldo'], 2) }}</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection