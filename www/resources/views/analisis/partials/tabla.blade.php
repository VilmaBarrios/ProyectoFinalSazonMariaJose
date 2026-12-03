{{-- Tabla para los cuadros de depreciación e impuestos --}}
@php
    $filas    = collect($datos['tabla'] ?? $datos['filas'] ?? $datos)->filter(fn ($f) => is_array($f) || is_object($f))->values();
    $resumen  = collect($datos)->filter(fn ($v) => is_scalar($v));
    $columnas = $filas->isNotEmpty() ? array_keys((array) $filas->first()) : [];
@endphp

@if ($filas->isNotEmpty())
    <div class="card p-0 overflow-hidden mb-2">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        @foreach ($columnas as $col)
                            <th class="text-end">{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filas as $fila)
                        <tr>
                            @foreach ((array) $fila as $valor)
                                <td class="text-end">{{ is_float($valor) ? number_format($valor, 2) : $valor }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@foreach ($resumen as $llave => $valor)
    <div class="small">
        <span class="text-secondary">{{ ucfirst(str_replace('_', ' ', $llave)) }}:</span>
        <span class="fw-semibold">{{ is_float($valor) ? number_format($valor, 2) : $valor }}</span>
    </div>
@endforeach