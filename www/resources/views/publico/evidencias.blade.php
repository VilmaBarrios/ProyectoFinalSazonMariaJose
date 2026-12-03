{{-- Hereda la estructura principal del portal público --}}
@extends('layouts.publico')

@section('title', 'Evidencias y Respaldos')

@section('content')
{{-- Título y descripción del repositorio documental --}}
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Repositorio Público de Evidencias</h1>
    <p class="text-secondary mb-0">Consulta y filtra las facturas, cotizaciones, recibos y anexos del proyecto.</p>
</div>

{{-- Formulario GET de búsqueda y filtros por palabra clave, tipo y año --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('publico.evidencias') }}" class="row g-2 align-items-end">
        {{-- Campo de búsqueda por texto libre --}}
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Buscar documento</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Título, proveedor, anexo...">
        </div>

        {{-- Selector desplegable por tipo de documento --}}
        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Tipo de documento</label>
            <select name="tipo" class="form-select">
                <option value="">Todos los tipos</option>
                @foreach ($tipos as $clave => $nombre)
                    <option value="{{ $clave }}" {{ request('tipo') === $clave ? 'selected' : '' }}>
                        {{ $nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Selector desplegable por año registrado --}}
        <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Periodo (Año)</label>
            <select name="periodo" class="form-select">
                <option value="">Todos</option>
                @foreach ($periodos as $anio)
                    <option value="{{ $anio }}" {{ (string) request('periodo') === (string) $anio ? 'selected' : '' }}>
                        {{ $anio }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Botones para ejecutar el filtro o limpiar los criterios activos --}}
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-amarillo w-100">
                <i class="bi bi-search"></i> Filtrar
            </button>
            @if (request()->hasAny(['q', 'tipo', 'periodo']))
                <a href="{{ route('publico.evidencias') }}" class="btn btn-outline-secondary" title="Limpiar">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Cuadrícula responsiva de tarjetas con cada evidencia encontrada --}}
<div class="row g-3">
    @forelse ($evidencias as $ev)
        <div class="col-md-6 col-lg-4">
            <div class="card p-3 h-100 d-flex flex-column">
                {{-- Cabecera de la tarjeta con insignia del tipo de documento y fecha --}}
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge" style="background: var(--vino)">
                        {{ $tipos[$ev->type] ?? ucfirst($ev->type) }}
                    </span>
                    <small class="text-muted">
                        {{ $ev->date ? $ev->date->format('d/m/Y') : 'Sin fecha' }}
                    </small>
                </div>

                {{-- Título del documento y entidad asociada (partida contable o alternativa) --}}
                <h6 class="fw-bold mb-1">{{ $ev->title }}</h6>
                <small class="text-secondary d-block mb-1">
                    <i class="bi bi-link-45deg"></i> {{ $ev->destino() }}
                </small>

                {{-- Metadatos opcionales: proveedor/fuente y número de anexo --}}
                @if ($ev->source)
                    <small class="text-muted d-block mb-1">Fuente: {{ $ev->source }}</small>
                @endif
                @if ($ev->annex)
                    <small class="text-muted d-block mb-2">Anexo: {{ $ev->annex }}</small>
                @endif

                {{-- Pie de tarjeta con enlace de descarga o vista previa del archivo --}}
                <div class="mt-auto pt-2 border-top d-flex justify-content-end">
                    @if ($ev->url())
                        <a href="{{ $ev->url() }}" target="_blank" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-file-earmark-arrow-down"></i> Ver respaldo
                        </a>
                    @else
                        <span class="small text-muted">Sin archivo adjunto</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">No se encontraron evidencias con los filtros seleccionados.</div>
        </div>
    @endforelse
</div>

{{-- Controles de paginación de Laravel --}}
<div class="mt-4">
    {{ $evidencias->links() }}
</div>
@endsection