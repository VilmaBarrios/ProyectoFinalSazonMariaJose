{{-- Pinta cualquier tabla del EconomicService: toma los encabezados de las llaves de la primera fila --}}
@php
    // Acepta un arreglo de filas o uno con la llave 'tabla' / 'filas'
    $filas   = collect($datos['tabla'] ?? $datos['filas'] ?? $datos)->filter(fn ($f) => is_array($f) || is_object($f))->values();
    $resumen = collect($datos)->filter(fn ($v) => is_scalar($v));
    $columnas = $filas->isNotEmpty() ? array_keys((array) $filas->first()) : [];
@endphp

@if ($filas->isNotEmpty())
    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                @foreach ($columnas as $col)
                    <th class="border px-2 py-1 text-left">{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($filas as $fila)
                <tr>
                    @foreach ((array) $fila as $valor)
                        <td class="border px-2 py-1 text-right">
                            {{ is_float($valor) ? number_format($valor, 2) : $valor }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@foreach ($resumen as $llave => $valor)
    <p class="mt-1 text-sm">
        <strong>{{ ucfirst(str_replace('_', ' ', $llave)) }}:</strong>
        {{ is_float($valor) ? number_format($valor, 2) : $valor }}
    </p>
@endforeach
