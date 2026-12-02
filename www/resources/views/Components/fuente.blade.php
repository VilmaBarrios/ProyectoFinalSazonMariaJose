@props(['model' => null, 'field'])

@php
    // Busca la evidencia de este campo en la relación evidences() del modelo
    $evidencia = ($model && method_exists($model, 'evidences'))
        ? $model->evidences->firstWhere('field', $field)
        : null;
@endphp

@if ($evidencia)
    <span class="text-xs text-green-700" title="{{ $evidencia->description }}">
        Fuente: {{ $evidencia->source ?? $evidencia->description ?? 'Evidencia' }}
        @if ($evidencia->file_path)
            · <a href="{{ \Illuminate\Support\Facades\Storage::url($evidencia->file_path) }}"
                 target="_blank" class="underline">ver archivo</a>
        @endif
    </span>
@else
    <span class="text-xs font-semibold text-red-600">Sin evidencia</span>
@endif
