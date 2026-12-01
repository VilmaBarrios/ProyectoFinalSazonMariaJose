{{-- Formulario compartido por crear y editar --}}
@php
    // Líneas a mostrar: las enviadas (si hubo error), las de la partida o dos vacías
    $lineas = old('detalles', isset($partida)
        ? $partida->details->map(fn ($d) => [
            'cuenta_id' => $d->account_id,
            'debe' => $d->debit > 0 ? $d->debit : '',
            'haber' => $d->credit > 0 ? $d->credit : '',
        ])->all()
        : [['cuenta_id' => '', 'debe' => '', 'haber' => ''], ['cuenta_id' => '', 'debe' => '', 'haber' => '']]);

    $tipos = ['activo' => 'Activo', 'pasivo' => 'Pasivo', 'patrimonio' => 'Patrimonio',
              'ingreso' => 'Ingresos', 'costo' => 'Costos', 'gasto' => 'Gastos'];
@endphp

{{-- Error general (partida no cuadra) --}}
@error('detalles')
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> {{ $message }}</div>
@enderror

<div class="card p-3 mb-3">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" max="{{ now()->toDateString() }}"
                   value="{{ old('fecha', isset($partida) ? $partida->date->toDateString() : now()->toDateString()) }}"
                   class="form-control @error('fecha') is-invalid @enderror">
            @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-9">
            <label class="form-label">Concepto</label>
            <input type="text" name="descripcion" maxlength="255"
                   value="{{ old('descripcion', $partida->description ?? '') }}"
                   class="form-control @error('descripcion') is-invalid @enderror"
                   placeholder="Ej: Compra de materia prima del mes">
            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

{{-- Líneas de la partida --}}
<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 mb-0">Movimientos</h2>
        <button type="button" class="btn btn-sm btn-outline-primary" id="agregarLinea">
            Agregar línea
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="min-width: 260px">Cuenta</th>
                    <th style="width: 170px" class="text-end">Debe</th>
                    <th style="width: 170px" class="text-end">Haber</th>
                    <th style="width: 50px"></th>
                </tr>
            </thead>
            <tbody id="lineas">
                @foreach ($lineas as $i => $linea)
                    <tr class="linea">
                        <td>
                            <select name="detalles[{{ $i }}][cuenta_id]"
                                    class="form-select form-select-sm @error("detalles.$i.cuenta_id") is-invalid @enderror">
                                <option value="">Elige una cuenta…</option>
                                @foreach ($cuentas as $tipo => $grupo)
                                    <optgroup label="{{ $tipos[$tipo] ?? $tipo }}">
                                        @foreach ($grupo as $cuenta)
                                            <option value="{{ $cuenta->id }}" @selected($linea['cuenta_id'] == $cuenta->id)>
                                                {{ $cuenta->code }} · {{ $cuenta->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error("detalles.$i.cuenta_id") <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" name="detalles[{{ $i }}][debe]"
                                   value="{{ $linea['debe'] }}"
                                   class="form-control form-control-sm text-end monto debe @error("detalles.$i.debe") is-invalid @enderror">
                            @error("detalles.$i.debe") <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" name="detalles[{{ $i }}][haber]"
                                   value="{{ $linea['haber'] }}"
                                   class="form-control form-control-sm text-end monto haber @error("detalles.$i.haber") is-invalid @enderror">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger quitar" title="Quitar línea">
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td class="text-end">Totales</td>
                    <td class="text-end" id="totalDebe">$0.00</td>
                    <td class="text-end" id="totalHaber">$0.00</td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">
                        <span id="estado" class="badge"></span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- Respaldo (opcional) --}}
<div class="card p-3 mb-3">
    <h2 class="h6">Documento de respaldo <small class="text-secondary fw-normal">(opcional)</small></h2>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label small">Tipo</label>
            <select name="respaldo_tipo" class="form-select @error('respaldo_tipo') is-invalid @enderror">
                <option value="">Elige…</option>
                @foreach (['factura' => 'Factura', 'recibo' => 'Recibo', 'ticket' => 'Ticket', 'cotizacion' => 'Cotización', 'foto' => 'Fotografía', 'otro' => 'Otro'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('respaldo_tipo') === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('respaldo_tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-8">
            <label class="form-label small">Archivo (JPG, PNG o PDF, máx. 5 MB)</label>
            <input type="file" name="respaldo" accept=".jpg,.jpeg,.png,.pdf"
                   class="form-control @error('respaldo') is-invalid @enderror">
            @error('respaldo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Guardar partida
    </button>
    <a href="{{ route('captura.partidas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>

@push('scripts')
<script>
    const tabla = document.getElementById('lineas');

    // Suma el debe y el haber y avisa si cuadra
    function calcular() {
        let debe = 0, haber = 0;
        tabla.querySelectorAll('.debe').forEach(c => debe += parseFloat(c.value) || 0);
        tabla.querySelectorAll('.haber').forEach(c => haber += parseFloat(c.value) || 0);

        document.getElementById('totalDebe').textContent = '$' + debe.toFixed(2);
        document.getElementById('totalHaber').textContent = '$' + haber.toFixed(2);

        const estado = document.getElementById('estado');
        const cuadra = debe > 0 && debe.toFixed(2) === haber.toFixed(2);
        estado.className = 'badge ' + (cuadra ? 'text-bg-success' : 'text-bg-danger');
        estado.textContent = cuadra ? '✔ La partida cuadra' : '✖ Debe y Haber no son iguales';
    }

    // Vuelve a numerar los nombres de los campos (detalles[0], detalles[1]...)
    function renumerar() {
        tabla.querySelectorAll('.linea').forEach((fila, i) => {
            fila.querySelectorAll('[name]').forEach(campo => {
                campo.name = campo.name.replace(/detalles\[\d+\]/, 'detalles[' + i + ']');
            });
        });
    }

    // Agregar línea: copia la primera y la deja vacía
    document.getElementById('agregarLinea').addEventListener('click', () => {
        const nueva = tabla.querySelector('.linea').cloneNode(true);
        nueva.querySelectorAll('input').forEach(c => c.value = '');
        nueva.querySelector('select').value = '';
        nueva.querySelectorAll('.is-invalid').forEach(c => c.classList.remove('is-invalid'));
        nueva.querySelectorAll('.invalid-feedback').forEach(e => e.remove());
        tabla.appendChild(nueva);
        renumerar();
    });

    // Quitar línea (mínimo deja 2)
    tabla.addEventListener('click', e => {
        if (e.target.closest('.quitar')) {
            if (tabla.querySelectorAll('.linea').length <= 2) {
                alert('La partida necesita al menos 2 líneas.');
                return;
            }
            e.target.closest('.linea').remove();
            renumerar();
            calcular();
        }
    });

    // Si escriben en debe, se borra el haber de esa línea (y al revés)
    tabla.addEventListener('input', e => {
        if (e.target.classList.contains('monto') && e.target.value) {
            const fila = e.target.closest('.linea');
            const otro = e.target.classList.contains('debe') ? '.haber' : '.debe';
            fila.querySelector(otro).value = '';
        }
        calcular();
    });

    calcular();
</script>
@endpush