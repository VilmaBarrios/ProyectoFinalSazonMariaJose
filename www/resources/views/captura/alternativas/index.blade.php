@extends('layouts.app')
@section('title', 'Alternativas de inversión')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Alternativas de inversión</h1>
        <a href="{{ route('captura.alternativas.create') }}" class="btn btn-primary">Nueva alternativa</a>
    </div>

    @if ($alternativas->count() < 2)
        <div class="alert alert-warning">Se necesitan al menos 2 alternativas para poder compararlas.</div>
    @endif

    <div class="row g-3">
        @forelse ($alternativas as $alt)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge text-bg-warning fs-6">{{ $alt->code }}</span>
                            <h2 class="h5 mb-0">{{ $alt->name }}</h2>
                        </div>
                        <p class="text-secondary small">{{ $alt->description ?: 'Sin descripción' }}</p>

                        <table class="table table-sm small mb-0">
                            <tr><td>Inversión inicial</td><td class="text-end">${{ number_format($alt->initial_cost, 2) }}</td></tr>
                            <tr><td>Vida útil</td><td class="text-end">{{ $alt->useful_life }} años</td></tr>
                            <tr><td>Valor de salvamento</td><td class="text-end">${{ number_format($alt->salvage_value, 2) }}</td></tr>
                            <tr><td>Costo de operación anual</td><td class="text-end">${{ number_format($alt->annual_operating_cost, 2) }}</td></tr>
                            <tr><td>Ingreso anual</td><td class="text-end">${{ number_format($alt->annual_income, 2) }}</td></tr>
                            <tr class="fw-semibold">
                                <td>Flujo neto anual</td>
                                <td class="text-end">${{ number_format($alt->annual_income - $alt->annual_operating_cost, 2) }}</td>
                            </tr>
                            <tr><td>TMAR · Impuesto</td><td class="text-end">{{ $alt->tmar * 100 }} % · {{ $alt->tax_rate * 100 }} %</td></tr>
                        </table>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                        <small class="text-secondary">{{ $alt->evidences_count }} evidencias</small>
                        <div class="text-nowrap">
                            <a href="{{ route('captura.alternativas.show', $alt) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                            <a href="{{ route('captura.alternativas.edit', $alt) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form method="POST" action="{{ route('captura.alternativas.destroy', $alt) }}" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar la alternativa {{ $alt->code }} y sus evidencias?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-4 text-center text-secondary">Todavía no hay alternativas registradas.</div>
            </div>
        @endforelse
    </div>
@endsection