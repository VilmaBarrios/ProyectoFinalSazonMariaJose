{{-- Filtro de fechas que usan el mayor, la balanza y los costos --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route($ruta) }}" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3">
                <label class="form-label small mb-1">Desde</label>
                <input type="date" name="desde" value="{{ $desde }}" class="form-control">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label small mb-1">Hasta</label>
                <input type="date" name="hasta" value="{{ $hasta }}" class="form-control">
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrar</button>
                <a href="{{ route($ruta) }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>

            @if ($errors->any())
                <div class="col-12">
                    <div class="text-danger small"><i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}</div>
                </div>
            @endif
        </form>
    </div>
</div>