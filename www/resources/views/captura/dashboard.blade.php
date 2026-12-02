@extends('layouts.app')
@section('title', 'Panel principal')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <h1 class="h4 mb-0">Bienvenido, {{ auth()->user()->name }}</h1>
        @if (auth()->user()->isAdmin())
            <span class="badge badge-codigo px-3 py-2">Administrador</span>
        @else
            <span class="badge text-bg-secondary px-3 py-2">Usuario de consulta</span>
        @endif
    </div>

    {{-- Resumen (lo ven todos) --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Cuentas', $cuentas],
            ['Partidas', $partidas],
            ['Alternativas', $alternativas],
            ['Evidencias', $evidencias],
        ] as [$titulo, $total])
            <div class="col-6 col-lg-3">
                <div class="card tarjeta-resumen p-3 h-100">
                    <small class="text-secondary">{{ $titulo }}</small>
                    <div class="fs-3 fw-bold">{{ $total }}</div>
                </div>
            </div>
        @endforeach
    </div>

    @if (auth()->user()->isAdmin())
        {{-- Accesos rápidos del administrador --}}
        <div class="card p-3 mb-4">
            <h2 class="h6 mb-3">Accesos rápidos</h2>
            <div class="d-flex flex-wrap gap-2">
                @foreach ([
                    ['captura.partidas.create', 'Nueva partida'],
                    ['captura.alternativas.index', 'Alternativas'],
                    ['captura.evidencias.create', 'Subir evidencia'],
                ] as [$ruta, $texto])
                    @if (Route::has($ruta))
                        <a href="{{ route($ruta) }}" class="btn btn-outline-secondary">{{ $texto }}</a>
                    @endif
                @endforeach
            </div>
        </div>
    @else
        {{-- Aviso para el usuario de consulta --}}
        <div class="alert alert-info">
            Tienes acceso de <strong>consulta</strong>: puedes ver los reportes y cálculos, pero no modificar datos.
        </div>
    @endif

    {{-- Últimas partidas (lo ven todos) --}}
    <div class="card p-3">
        <h2 class="h6 mb-3">Últimas partidas registradas</h2>
        <table class="table table-sm mb-0">
            <thead>
                <tr><th>N°</th><th>Fecha</th><th>Concepto</th></tr>
            </thead>
            <tbody>
                @forelse ($ultimas as $p)
                    <tr>
                        <td>{{ $p->number }}</td>
                        <td>{{ $p->date->format('d/m/Y') }}</td>
                        <td>{{ $p->description }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-secondary">Todavía no hay partidas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection