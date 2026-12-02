{{-- Formulario compartido por subir y editar --}}
@php
    $respalda = old('respalda', $respaldaElegido);
@endphp

<div class="card p-3 mb-3">
    <h2 class="h6 mb-3">¿Qué respalda esta evidencia?</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Registro</label>
            <select name="respalda" id="respalda" class="form-select @error('respalda') is-invalid @enderror">
                <option value="">Elige…</option>
                <optgroup label="Alternativas de inversión">
                    @foreach ($alternativas as $alt)
                        <option value="alternativa:{{ $alt->id }}" @selected($respalda === "alternativa:$alt->id")>
                            Alternativa {{ $alt->code }} · {{ $alt->name }}
                        </option>
                    @endforeach
                </optgroup>
                <optgroup label="Partidas del Libro Diario">
                    @foreach ($partidas as $p)
                        <option value="partida:{{ $p->id }}" @selected($respalda === "partida:$p->id")>
                            Partida N° {{ $p->number }} · {{ $p->description }}
                        </option>
                    @endforeach
                </optgroup>
            </select>
            @error('respalda') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Solo aparece si se elige una alternativa --}}
        <div class="col-md-6" id="cajaDato">
            <label class="form-label">Dato que respalda</label>
            <select name="field" class="form-select @error('field') is-invalid @enderror">
                <option value="">Elige…</option>
                @foreach (\App\Models\InvestmentAlternative::CAMPOS as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('field', $evidencia->field) === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('field') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h2 class="h6 mb-3">Datos del documento</h2>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Título</label>
            <input type="text" name="title" maxlength="150" value="{{ old('title', $evidencia->title) }}"
                   class="form-control @error('title') is-invalid @enderror" placeholder="Ej: Cotización de cocina industrial">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror">
                <option value="">Elige…</option>
                @foreach (\App\Models\Evidence::TIPOS as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('type', $evidencia->type) === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Fuente <small class="text-secondary">(opcional)</small></label>
            <input type="text" name="source" maxlength="255" value="{{ old('source', $evidencia->source) }}"
                   class="form-control @error('source') is-invalid @enderror" placeholder="Ej: Ferretería XYZ, San Miguel">
            @error('source') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Fecha <small class="text-secondary">(opcional)</small></label>
            <input type="date" name="date" max="{{ now()->toDateString() }}"
                   value="{{ old('date', $evidencia->date?->toDateString()) }}"
                   class="form-control @error('date') is-invalid @enderror">
            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">N° de anexo <small class="text-secondary">(opcional)</small></label>
            <input type="text" name="annex" maxlength="10" value="{{ old('annex', $evidencia->annex) }}"
                   class="form-control @error('annex') is-invalid @enderror" placeholder="Ej: 3">
            @error('annex') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">
                Archivo (JPG, PNG o PDF, máx. 5 MB)
                @if ($evidencia->exists)
                    <small class="text-secondary">· déjalo vacío para conservar el actual</small>
                @endif
            </label>
            <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.pdf"
                   class="form-control @error('archivo') is-invalid @enderror">
            @error('archivo') <div class="invalid-feedback">{{ $message }}</div> @enderror

            @if ($evidencia->url())
                <div class="small mt-2">
                    Archivo actual: <a href="{{ $evidencia->url() }}" target="_blank">abrir</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Guardar evidencia</button>
    <a href="{{ route('captura.evidencias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>

@push('scripts')
<script>
    // Muestra "Dato que respalda" solo si se elige una alternativa
    const respalda = document.getElementById('respalda');
    const cajaDato = document.getElementById('cajaDato');

    function mostrarDato() {
        cajaDato.style.display = respalda.value.startsWith('alternativa:') ? '' : 'none';
    }

    respalda.addEventListener('change', mostrarDato);
    mostrarDato();
</script>
@endpush