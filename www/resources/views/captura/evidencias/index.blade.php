@extends('layouts.app')
@section('title', 'Evidencias')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Evidencias</h1>
        <a href="{{ route('captura.evidencias.create') }}" class="btn btn-primary">Subir evidencia</a>
    </div>

    {{-- Filtros --}}
    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Buscar</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control form-control-sm"
                       placeholder="Título o fuente">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Tipo</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach (\App\Models\Evidence::TIPOS as $valor => $texto)
                        <option value="{{ $valor }}" @selected(request('tipo') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Respalda</label>
                <select name="respalda" class="form-select form-select-sm">
                    <option value="">Todo</option>
                    <option value="partidas" @selected(request('respalda') === 'partidas')>Partidas</option>
                    <option value="alternativas" @selected(request('respalda') === 'alternativas')>Alternativas</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Archivo</label>
                <select name="archivo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="sin" @selected(request('archivo') === 'sin')>Sin archivo</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary flex-fill">Filtrar</button>
                <a href="{{ route('captura.evidencias.index') }}" class="btn btn-sm btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Respalda</th>
                        <th>Fecha</th>
                        <th>Anexo</th>
                        <th>Archivo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($evidencias as $ev)
                        <tr>
                            <td>
                                {{ $ev->title }}
                                @if ($ev->source)
                                    <div class="small text-secondary">{{ $ev->source }}</div>
                                @endif
                            </td>
                            <td>{{ \App\Models\Evidence::TIPOS[$ev->type] ?? $ev->type }}</td>
                            <td>{{ $ev->destino() }}</td>
                            <td>{{ $ev->date?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $ev->annex ?? '—' }}</td>
                            <td>
                                @if ($ev->url())
                                    <a href="{{ $ev->url() }}" target="_blank" class="btn btn-sm btn-outline-success">Abrir</a>
                                @else
                                    <span class="badge text-bg-danger">Sin archivo</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('captura.evidencias.edit', $ev) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('captura.evidencias.destroy', $ev) }}" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar esta evidencia y su archivo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No hay evidencias con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $evidencias->links() }}</div>
@endsection