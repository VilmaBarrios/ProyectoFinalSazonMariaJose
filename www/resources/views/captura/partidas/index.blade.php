@extends('layouts.app')
@section('title', 'Libro Diario')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Libro Diario</h1>
        <a href="{{ route('captura.partidas.create') }}" class="btn btn-primary">
            Nueva partida
        </a>
    </div>

    {{-- Filtros --}}
    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1">Buscar</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control form-control-sm"
                       placeholder="N° o concepto">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-sm btn-primary flex-fill" title="Buscar">Buscar</button>
                <a href="{{ route('captura.partidas.index') }}" class="btn btn-sm btn-outline-secondary flex-fill" title="Limpiar">Limpiar
                </a>
            </div>
        </div>
        @if ($errors->any())
            <div class="text-danger small mt-2">{{ $errors->first() }}</div>
        @endif
    </form>

    {{-- Tabla --}}
    <div class="card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Fecha</th>
                        <th>Concepto</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Respaldo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partidas as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->number }}</td>
                            <td>{{ $p->date->format('d/m/Y') }}</td>
                            <td>{{ $p->description }}</td>
                            <td class="text-end">${{ number_format($p->total, 2) }}</td>
                            <td class="text-center">
                                @if ($p->evidences_count)
                                    <i class="bi bi-paperclip text-success" title="Tiene respaldo"></i>Tiene respaldo
                                @else
                                    <i class="bi bi-dash text-secondary" title="Sin respaldo"></i>Sin respaldo
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('captura.partidas.show', $p) }}" class="btn btn-sm btn-outline-secondary" title="Ver">Ver
                                </a>
                                <a href="{{ route('captura.partidas.edit', $p) }}" class="btn btn-sm btn-outline-primary" title="Editar">Editar
                                </a>
                                <form method="POST" action="{{ route('captura.partidas.destroy', $p) }}" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar la partida N° {{ $p->number }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No hay partidas con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $partidas->links() }}</div>
@endsection