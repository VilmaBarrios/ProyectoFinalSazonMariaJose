{{-- Formulario compartido por crear y editar --}}
@php
    // Al editar, la TMAR y el impuesto se muestran en porcentaje
    $tmar = old('tmar', isset($alternativa) ? $alternativa->tmar * 100 : 12);
    $impuesto = old('tax_rate', isset($alternativa) ? $alternativa->tax_rate * 100 : 25);
@endphp

<div class="card p-3 mb-3">
    <h2 class="h6 mb-3">Datos generales</h2>
    <div class="row g-3">
        <div class="col-md-2">
            <label class="form-label">Código</label>
            <input type="text" name="code" maxlength="5" value="{{ old('code', $alternativa->code ?? '') }}"
                   class="form-control text-uppercase @error('code') is-invalid @enderror" placeholder="A">
            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-10">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" maxlength="100" value="{{ old('name', $alternativa->name ?? '') }}"
                   class="form-control @error('name') is-invalid @enderror" placeholder="Ej: Equipo nuevo">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Descripción <small class="text-secondary">(opcional)</small></label>
            <textarea name="description" rows="2" maxlength="500"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Ej: Compra de cocina industrial nueva">{{ old('description', $alternativa->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h2 class="h6 mb-3">Parámetros económicos</h2>
    <div class="row g-3">
        @foreach ([
            ['initial_cost', 'Inversión inicial (P)', '$', null, '0.01'],
            ['useful_life', 'Vida útil (n)', null, 'años', '1'],
            ['salvage_value', 'Valor de salvamento (VS)', '$', null, '0.01'],
            ['annual_operating_cost', 'Costo de operación anual (COA)', '$', null, '0.01'],
            ['annual_income', 'Ingreso anual', '$', null, '0.01'],
        ] as [$campo, $etiqueta, $antes, $despues, $paso])
            <div class="col-md-4">
                <label class="form-label">{{ $etiqueta }}</label>
                <div class="input-group has-validation">
                    @if ($antes) <span class="input-group-text">{{ $antes }}</span> @endif
                    <input type="number" step="{{ $paso }}" min="0" name="{{ $campo }}" id="{{ $campo }}"
                           value="{{ old($campo, $alternativa->$campo ?? '') }}"
                           class="form-control @error($campo) is-invalid @enderror">
                    @if ($despues) <span class="input-group-text">{{ $despues }}</span> @endif
                    @error($campo) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        @endforeach

        <div class="col-md-4">
            <label class="form-label">Flujo neto anual</label>
            <div class="form-control bg-light fw-semibold" id="flujoNeto">$0.00</div>
            <small class="text-secondary">Ingreso anual − Costo de operación</small>
        </div>

        <div class="col-md-4">
            <label class="form-label">TMAR</label>
            <div class="input-group has-validation">
                <input type="number" step="0.01" min="0" name="tmar" value="{{ $tmar }}"
                       class="form-control @error('tmar') is-invalid @enderror">
                <span class="input-group-text">%</span>
                @error('tmar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tasa de impuesto</label>
            <div class="input-group has-validation">
                <input type="number" step="0.01" min="0" name="tax_rate" value="{{ $impuesto }}"
                       class="form-control @error('tax_rate') is-invalid @enderror">
                <span class="input-group-text">%</span>
                @error('tax_rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Guardar alternativa</button>
    <a href="{{ route('captura.alternativas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>

@push('scripts')
<script>
    // Muestra el flujo neto mientras se escriben los datos
    function flujoNeto() {
        const ingreso = parseFloat(document.getElementById('annual_income').value) || 0;
        const costo = parseFloat(document.getElementById('annual_operating_cost').value) || 0;
        const flujo = ingreso - costo;
        const caja = document.getElementById('flujoNeto');

        caja.textContent = '$' + flujo.toFixed(2);
        caja.classList.toggle('text-danger', flujo < 0);
    }

    document.getElementById('annual_income').addEventListener('input', flujoNeto);
    document.getElementById('annual_operating_cost').addEventListener('input', flujoNeto);
    flujoNeto();
</script>
@endpush