@props(['model' => null, 'field'])

@php
    // Busca si ese dato tiene evidencia guardada
    $evidencia = ($model && method_exists($model, 'evidences'))
        ? $model->evidences->first(fn ($e) => ($e->field ?? $e->field_name ?? null) === $field)
        : null;

    $texto   = $evidencia ? ($evidencia->source ?? $evidencia->description ?? 'Evidencia') : null;
    $archivo = $evidencia ? ($evidencia->file_path ?? $evidencia->path ?? null) : null;
@endphp

@if ($evidencia)
    <span class="text-xs text-green-700" title="{{ $evidencia->description ?? '' }}">
        Fuente: {{ $texto }}
        @if ($archivo)
            · <a href="{{ \Illuminate\Support\Facades\Storage::url($archivo) }}"
                 target="_blank" class="underline">ver archivo</a>
        @endif
    </span>
@else
    <span class="text-xs font-semibold text-red-600">Sin evidencia</span>
@endif