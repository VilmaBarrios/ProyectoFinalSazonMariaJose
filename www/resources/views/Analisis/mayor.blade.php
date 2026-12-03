@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-6">
    <h1 class="mb-4 text-2xl font-bold">Libro Mayor (Cuentas T)</h1>

    @include('Analisis.Partials.filtro', ['ruta' => 'analisis.mayor'])

    @if ($cuentas->isEmpty())
        <p class="text-gray-600">No hay movimientos en estas fechas.</p>
    @endif

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($cuentas as $c)
            <div class="rounded border shadow-sm">
                {{-- Nombre de la cuenta arriba de la T --}}
                <div class="border-b-2 border-black bg-gray-100 px-3 py-2 text-center font-semibold">
                    {{ $c['codigo'] }} — {{ $c['nombre'] }}
                </div>

                <div class="grid grid-cols-2 text-sm">
                    {{-- Lado del debe --}}
                    <div class="border-r-2 border-black p-2">
                        <p class="mb-1 text-center text-xs font-bold text-gray-500">DEBE</p>
                        @foreach ($c['cargos'] as $m)
                            <div class="flex justify-between" title="{{ $m['concepto'] }}">
                                <span class="text-gray-500">#{{ $m['asiento'] }}</span>
                                <span>${{ number_format($m['monto'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    {{-- Lado del haber --}}
                    <div class="p-2">
                        <p class="mb-1 text-center text-xs font-bold text-gray-500">HABER</p>
                        @foreach ($c['abonos'] as $m)
                            <div class="flex justify-between" title="{{ $m['concepto'] }}">
                                <span class="text-gray-500">#{{ $m['asiento'] }}</span>
                                <span>${{ number_format($m['monto'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Totales y saldo --}}
                <div class="grid grid-cols-2 border-t text-sm font-semibold">
                    <div class="border-r-2 border-black p-2 text-right">${{ number_format($c['total_debe'], 2) }}</div>
                    <div class="p-2 text-right">${{ number_format($c['total_haber'], 2) }}</div>
                </div>
                <div class="border-t bg-gray-50 px-3 py-2 text-sm">
                    Saldo {{ strtolower($c['naturaleza']) }}:
                    <strong class="{{ $c['saldo'] < 0 ? 'text-red-600' : '' }}">${{ number_format($c['saldo'], 2) }}</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection