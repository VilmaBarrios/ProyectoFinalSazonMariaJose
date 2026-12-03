@props(['model' => null, 'field'])

@php
    // Evidencias que respaldan este dato
    $evidencias = ($model && method_exists($model, 'evidences'))
        ? $model->evidences->where('field', $field)
        : collect();
@endphp

<div class="d-flex flex-wrap gap-1">
    @forelse ($evidencias as $ev)
        @if ($ev->url())
            <a href="{{ $ev->url() }}" target="_blank" class="badge text-bg-success text-decoration-none">
                {{ $ev->title }}
            </a>
        @else
            <span class="badge text-bg-secondary" title="Todavía no tiene archivo">{{ $ev->title }}</span>
        @endif
    @empty
        <span class="badge text-bg-danger">Sin evidencia</span>
    @endforelse
</div>