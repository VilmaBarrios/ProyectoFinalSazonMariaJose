@extends('layouts.app')
@section('title', 'Alternativa '.$alternativa->code)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">
            <span class="badge text-bg-warning">{{ $alternativa->code }}</span> {{ $alternativa->name }}
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('captura.alternativas.edit', $alternativa) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('captura.alternativas.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>

    @if ($alternativa->description)
        <p class="text-secondary">{{ $alternativa->description }}</p>
    @endif

    {{-- Cada dato con su evidencia de respaldo --}}
    <div class="card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dato</th>
                        <th class="text-end">Valor</th>
                        <th>Evidencia de respaldo</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (\App\Models\InvestmentAlternative::CAMPOS as $campo => $nombre)
                        @php
                            $valor = match ($campo) {
                                'useful_life' => $alternativa->useful_life.' años',
                                'tmar', 'tax_rate' => ($alternativa->$campo * 100).' %',
                                default => '$'.number_format($alternativa->$campo, 2),
                            };
                            $evidencias = $alternativa->evidences->where('field', $campo);
                        @endphp
                        <tr>
                            <td>{{ $nombre }}</td>
                            <td class="text-end fw-semibold">{{ $valor }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($evidencias as $ev)
                                        @if ($ev->url())
                                            <a href="{{ $ev->url() }}" target="_blank" class="badge text-bg-success text-decoration-none">
                                                {{ $ev->title }}
                                            </a>
                                        @else
                                            <span class="badge text-bg-secondary" title="Todavía no tiene archivo">{{ $ev->title }}</span>
                                        @endif
                                    @empty
                                        <span class="badge text-bg-danger">Sin evidencia</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('captura.evidencias.create', ['respalda' => 'alternativa:'.$alternativa->id, 'field' => $campo]) }}"
                                   class="btn btn-sm btn-outline-secondary text-nowrap">Agregar evidencia</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td>Flujo neto anual</td>
                        <td class="text-end">${{ number_format($alternativa->annual_income - $alternativa->annual_operating_cost, 2) }}</td>
                        <td colspan="2" class="small text-secondary fw-normal">Ingreso anual − Costo de operación</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Qué significa cada color --}}
    <div class="small text-secondary mt-2">
        <span class="badge text-bg-success">Verde</span> con archivo ·
        <span class="badge text-bg-secondary">Gris</span> registrada sin archivo ·
        <span class="badge text-bg-danger">Rojo</span> sin evidencia
    </div>
@endsection