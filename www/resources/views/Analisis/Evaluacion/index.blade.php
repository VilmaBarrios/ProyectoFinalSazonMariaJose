@extends('layouts.app')
@section('title', 'Evaluación de Inversión')

@php
    // Para mostrar bonito los números
    $dinero = fn ($v) => is_numeric($v) ? '$' . number_format($v, 2) : 'N/D';
    $pct    = fn ($v) => is_numeric($v) ? number_format($v * 100, 2) . ' %' : 'N/D';
    $num    = fn ($v) => is_numeric($v) ? number_format($v, 4) : 'N/D';
@endphp

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Evaluación de Inversión</h1>
    </div>

    @if ($alternativas->count() < 2)
        <div class="alert alert-warning">Se necesitan al menos 2 alternativas para poder compararlas.</div>
    @else
        {{-- Para escoger las alternativas y la TMAR --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('analisis.evaluacion') }}" class="row g-2 align-items-end">
                    @foreach (['a' => 'Alternativa A', 'b' => 'Alternativa B'] as $campo => $etiqueta)
                        <div class="col-md-4">
                            <label class="form-label small mb-1">{{ $etiqueta }}</label>
                            <select name="{{ $campo }}" class="form-select">
                                @foreach ($alternativas as $alt)
                                    <option value="{{ $alt->id }}" @selected($seleccion[$campo] === $alt->id)>{{ $alt->code }} · {{ $alt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <div class="col-6 col-md-2">
                        <label class="form-label small mb-1">TMAR (%)</label>
                        <input type="number" step="0.01" name="tmar" value="{{ $tmar }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-calculator"></i> Calcular</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Si algún dato está mal se avisa aquí --}}
        @if ($error)
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> {{ $error }}</div>
        @endif

        @if ($resultado)
            @php($a = $resultado['a'])
            @php($b = $resultado['b'])

            {{-- Cuadro para comparar las dos --}}
            <div class="card p-0 overflow-hidden mb-3">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Indicador (TMAR {{ $tmar }} %)</th>
                                <th class="text-end"><span class="badge text-bg-warning">{{ $a['modelo']->code }}</span> {{ $a['modelo']->name }}</th>
                                <th class="text-end"><span class="badge text-bg-warning">{{ $b['modelo']->code }}</span> {{ $b['modelo']->name }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>VPN</td><td class="text-end">{{ $dinero($a['vpn']) }}</td><td class="text-end">{{ $dinero($b['vpn']) }}</td></tr>
                            <tr><td>VPN en {{ $resultado['horizonte'] }} años (MCM)</td><td class="text-end">{{ $dinero($a['vpn_horizonte']) }}</td><td class="text-end">{{ $dinero($b['vpn_horizonte']) }}</td></tr>
                            <tr><td>TIR</td><td class="text-end">{{ $pct($a['tir']) }}</td><td class="text-end">{{ $pct($b['tir']) }}</td></tr>
                            <tr><td>CAUE</td><td class="text-end">{{ $dinero($a['caue']) }}</td><td class="text-end">{{ $dinero($b['caue']) }}</td></tr>
                            <tr><td>Relación B/C</td><td class="text-end">{{ $num($a['bc']) }}</td><td class="text-end">{{ $num($b['bc']) }}</td></tr>
                            <tr><td>VAE</td><td class="text-end">{{ $dinero($a['vae']) }}</td><td class="text-end">{{ $dinero($b['vae']) }}</td></tr>
                            <tr class="fw-semibold"><td>TIR incremental</td><td colspan="2" class="text-center">{{ $pct($resultado['tir_incremental']) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- La que conviene más --}}
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="bi bi-trophy-fill fs-5"></i>
                <div>
                    <strong>Recomendada:</strong> {{ $resultado['recomendada']->name }}
                    <span class="small">(tiene el mayor VAE con TMAR de {{ $tmar }} %)</span>
                </div>
            </div>

            {{-- Botones para ver el detalle de cada una --}}
            <div class="d-flex flex-wrap gap-2">
                @foreach ([$a, $b] as $x)
                    <a href="{{ route('analisis.evaluacion.show', ['alternativa' => $x['modelo'], 'tmar' => $tmar]) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-eye"></i> Detalle de {{ $x['modelo']->code }}
                    </a>
                @endforeach
                <a href="{{ route('analisis.evaluacion.json', ['a' => $a['modelo']->id, 'b' => $b['modelo']->id, 'tmar' => $tmar]) }}"
                   target="_blank" class="btn btn-outline-primary ms-auto">
                    <i class="bi bi-filetype-json"></i> Ver JSON
                </a>
            </div>
        @endif
    @endif
@endsection