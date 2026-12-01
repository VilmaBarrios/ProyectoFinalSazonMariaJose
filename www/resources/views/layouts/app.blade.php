<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · El Sazon de Maria Jose</title>

    {{-- Bootstrap, íconos y tipografía --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Colores del proyecto */
        :root {
            --mostaza: #e9b949;
            --mostaza-suave: #fbf1d3;
            --cafe: #5a3e2b;
            --cafe-claro: #7a5a43;
            --fondo: #fdfaf3;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--fondo);
            color: #3a3a3a;
        }

        /* Menú lateral */
        .menu-lateral {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--cafe) 0%, var(--cafe-claro) 100%);
        }
        .menu-lateral .marca {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .menu-lateral .marca i {
            font-size: 2rem;
            color: var(--mostaza);
        }
        .menu-lateral .grupo {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,255,255,.55);
            padding: 1.25rem 1.25rem .4rem;
        }
        .menu-lateral .nav-link {
            color: rgba(255,255,255,.9);
            padding: .55rem 1.25rem;
            border-left: 3px solid transparent;
            font-size: .92rem;
        }
        .menu-lateral .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }
        .menu-lateral .nav-link.active {
            background: rgba(233,185,73,.18);
            border-left-color: var(--mostaza);
            color: #fff;
            font-weight: 500;
        }
        .menu-lateral .nav-link i {
            width: 1.5rem;
        }

        /* Barra superior */
        .barra-superior {
            background: #fff;
            border-bottom: 3px solid var(--mostaza);
        }

        /* Tarjetas */
        .card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 2px 8px rgba(90,62,43,.08);
        }

        /* Encabezados de tablas */
        .table thead th,
        .table .table-light th,
        .table .table-light td {
            background: var(--mostaza-suave);
            color: var(--cafe);
        }

        /* Botones */
        .btn-primary,
        .nav-pills .nav-link.active {
            background: var(--mostaza);
            border-color: var(--mostaza);
            color: var(--cafe);
            font-weight: 500;
        }
        .btn-primary:hover {
            background: #d9a632;
            border-color: #d9a632;
            color: var(--cafe);
        }
        .nav-pills .nav-link {
            color: var(--cafe);
        }

        /* Textos y enlaces */
        a {
            color: var(--cafe-claro);
        }
        h1, .h4 {
            color: var(--cafe);
            font-weight: 600;
        }
                /* Pie de página */
        .pie {
            background: var(--cafe);
            color: rgba(255,255,255,.8);
            border-top: 3px solid var(--mostaza);
        }
        .pie .nombres {
            color: var(--mostaza);
            font-weight: 500;
        }

        /* En celular el menú ocupa todo el ancho */
        @media (max-width: 991.98px) {
            .menu-lateral {
                width: 100%;
            }
        }
    </style>
</head>
<body>

@php
    // Menú de cada módulo: [ruta, ícono, texto]
    $menu = [
        'Registro' => [
            ['captura.partidas.index', 'bi-journal-text', 'Libro Diario'],
            ['captura.alternativas.index', 'bi-sliders', 'Alternativas'],
            ['captura.evidencias.index', 'bi-paperclip', 'Evidencias'],
        ],
        'Análisis' => [
            ['analisis.mayor', 'bi-grid-3x3', 'Libro Mayor'],
            ['analisis.balanza', 'bi-scale', 'Balanza de Comprobación'],
            ['analisis.costos', 'bi-basket', 'Estado de Costo'],
            ['analisis.evaluacion', 'bi-graph-up-arrow', 'Evaluación de Inversión'],
        ],
        'Reportes' => [
            ['reportes.resultados', 'bi-receipt', 'Estado de Resultados'],
            ['reportes.balance', 'bi-bank', 'Balance General'],
            ['reportes.verificacion', 'bi-check2-square', 'Verificación Cruzada'],
        ],
    ];
@endphp

<div class="d-lg-flex">

    {{-- Menú lateral (en celular se abre con el botón ☰) --}}
    <aside class="offcanvas-lg offcanvas-start menu-lateral text-white" tabindex="-1" id="menuLateral">
        <div class="marca d-flex align-items-center gap-2">
            <div>
                <div class="fw-bold fs-5 lh-1">Comedor El Sazon de Maria Jose</div>
                <small class="text-white-50">Sistema contable y de inversión</small>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto d-lg-none"
                    data-bs-dismiss="offcanvas" data-bs-target="#menuLateral"></button>
        </div>

        <nav class="nav flex-column pb-4">
            @foreach ($menu as $grupo => $enlaces)
                @php $existentes = array_filter($enlaces, fn ($e) => Route::has($e[0])); @endphp

                @if (count($existentes))
                    <div class="grupo">{{ $grupo }}</div>
                    @foreach ($existentes as [$ruta, $icono, $texto])
                        <a href="{{ route($ruta) }}"
                           class="nav-link {{ request()->routeIs($ruta.'*') ? 'active' : '' }}">
                            <i class="bi {{ $icono }}"></i> {{ $texto }}
                        </a>
                    @endforeach
                @endif
            @endforeach

            @if (Route::has('publico.inicio'))
                <div class="grupo">Público</div>
                <a href="{{ route('publico.inicio') }}" class="nav-link" target="_blank">
                    <i class="bi bi-globe2"></i> Ver sitio público
                </a>
            @endif
        </nav>
    </aside>

    {{-- Contenido principal --}}
    <div class="flex-grow-1 d-flex flex-column min-vh-100">

        {{-- Barra superior --}}
        <header class="barra-superior d-flex align-items-center px-3 px-lg-4 py-2">
            <button class="btn btn-sm btn-outline-secondary d-lg-none me-2"
                    data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold text-secondary">@yield('title', 'Inicio')</span>

            @auth
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="small text-secondary d-none d-sm-inline">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-box-arrow-right"></i> Salir
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
        </header>

        <main class="flex-grow-1 p-3 p-lg-4">
            {{-- Mensajes de éxito o error --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
               <footer class="pie text-center small py-3">
            <div>
                Universidad de El Salvador · Facultad Multidisciplinaria Oriental ·
                Proyecto Integrador Ciclo II-2026
            </div>
            <div class="mt-1 nombres">
                Vilma Barrios · Vilma Gutiérrez · Madelyn Martínez
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>