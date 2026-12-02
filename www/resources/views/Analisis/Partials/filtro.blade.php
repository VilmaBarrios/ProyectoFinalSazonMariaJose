{{-- Filtro de fechas reutilizable: @include('analisis.partials.filtro', ['ruta' => 'analisis.mayor']) --}}
<form method="GET" action="{{ route($ruta) }}" class="mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-sm font-medium">Desde</label>
        <input type="date" name="desde" value="{{ $desde }}" class="rounded border px-2 py-1">
    </div>
    <div>
        <label class="block text-sm font-medium">Hasta</label>
        <input type="date" name="hasta" value="{{ $hasta }}" class="rounded border px-2 py-1">
    </div>
    <button class="rounded bg-blue-600 px-4 py-1.5 text-white">Filtrar</button>
    <a href="{{ route($ruta) }}" class="text-sm underline">Limpiar</a>

    @if ($errors->any())
        <p class="w-full text-sm text-red-600">{{ $errors->first() }}</p>
    @endif
</form>
