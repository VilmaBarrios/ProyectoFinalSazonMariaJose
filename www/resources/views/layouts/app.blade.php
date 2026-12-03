<!DOCTYPE html>
<html lang="es" data-marcar="{{ session('marcar_pestana') ? '1' : '0' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>

    {{-- Bootstrap, íconos y tipografía --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Revisa si esta pestaña fue donde se inició sesión --}}
    <script>
        (function () {
            const html = document.documentElement;

            if (html.dataset.marcar === '1') {
                sessionStorage.setItem('pestana_autorizada', '1');
            }
            if (!sessionStorage.getItem('pestana_autorizada')) {
                html.classList.add('pestana-bloqueada');
            }
        })();
    </script>

    <style>
        /* Colores del comedor */
        :root {
            --vino: #7a1f2b;            /* rojo vino: menú y títulos */
            --rojo: #c0392b;            /* rojo: degradado */
            --naranja: #e67e22;         /* naranja: enlaces y detalles */
            --amarillo: #f5b82e;        /* amarillo: botones y activo */
            --amarillo-oscuro: #e0a015; /* amarillo al pasar el mouse */
            --amarillo-suave: #fff3d6;  /* fondo de tablas */
            --gris: #3f3f46;            /* gris oscuro: pie de página */
            --fondo: #f5f4f2;           /* gris claro del fondo */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--fondo);
            color: #3a3a3a;
        }

        /* ===== Menú lateral ===== */
        .menu-lateral {
            width: 270px;
            background-image: linear-gradient(180deg, var(--vino) 0%, var(--rojo) 100%);
            display: flex;
            flex-direction: column;
        }

        /* En pantalla grande el menú se queda fijo */
        @media (min-width: 992px) {
            .menu-lateral {
                position: sticky !important;
                top: 0;
                height: 100vh;
                overflow-y: auto;
                flex-shrink: 0;
            }
        }

        .menu-lateral .marca {
            padding: 1.5rem 1.25rem;
        }
        .menu-lateral .logo {
            width: 46px;
            height: 46px;
            border-radius: .8rem;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        /* Títulos de cada grupo */
        .menu-lateral .grupo {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255, 255, 255, .5);
            padding: 1.2rem 1.5rem .5rem;
        }
        .menu-lateral .grupo::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, .15);
        }

        /* Enlaces */
        .menu-lateral .nav-link {
            color: rgba(255, 255, 255, .85);
            margin: .15rem .9rem;
            padding: .6rem .9rem;
            border-radius: .65rem;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            transition: all .2s;
        }
        .menu-lateral .nav-link i {
            font-size: 1.05rem;
        }
        .menu-lateral .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
            transform: translateX(3px);
        }
        .menu-lateral .nav-link.active {
            background: var(--amarillo);
            color: var(--vino);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
        }

        /* Tarjeta del usuario (abajo del menú) */
        .tarjeta-usuario {
            margin: auto .9rem 1rem;
            padding: .8rem;
            border-radius: .8rem;
            background: rgba(0, 0, 0, .15);
        }
        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-salir {
            color: rgba(255, 255, 255, .75);
            font-size: 1.15rem;
        }
        .btn-salir:hover {
            color: #fff;
        }

        /* ===== Barra superior ===== */
        .barra-superior {
            background: #fff;
            border-bottom: 3px solid var(--naranja);
        }

        /* ===== Contenido ===== */
        .card {
            border: none;
            border-radius: .9rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }
        .table thead th,
        .table .table-light th,
        .table .table-light td {
            background: var(--amarillo-suave);
            color: var(--vino);
        }
        .btn-primary,
        .nav-pills .nav-link.active {
            background: var(--amarillo);
            border-color: var(--amarillo);
            color: var(--vino);
            font-weight: 500;
        }
        .btn-primary:hover {
            background: var(--amarillo-oscuro);
            border-color: var(--amarillo-oscuro);
            color: var(--vino);
        }
        .nav-pills .nav-link {
            color: var(--vino);
        }
        a {
            color: var(--naranja);
        }
        h1, .h4 {
            color: var(--vino);
            font-weight: 600;
        }

        /* Etiqueta del código de alternativa (A, B) */
        .badge-codigo {
            background: var(--vino);
            color: #fff;
        }

        /* Tarjetas del resumen del inicio */
        .tarjeta-resumen {
            border-left: 4px solid var(--vino) !important;
        }

        /* ===== Pie de página ===== */
        .pie {
            background: var(--gris);
            color: rgba(255, 255, 255, .75);
            border-top: 3px solid var(--naranja);
        }
        .pie .nombres {
            color: var(--amarillo);
            font-weight: 500;
        }

        /* Pestaña no autorizada: oculta el sistema y muestra el aviso */
        .aviso-pestana {
            display: none;
        }
        .pestana-bloqueada .contenido-sistema {
            display: none !important;
        }
        .pestana-bloqueada .aviso-pestana {
            display: flex;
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

{{-- Aviso que se muestra en una pestaña nueva --}}
<div class="aviso-pestana min-vh-100 align-items-center justify-content-center p-3">
    <div class="card p-4 text-center" style="max-width: 460px">
        <h1 class="h5">Sesión abierta en otra pestaña</h1>
        <p class="text-secondary mb-4">
            Por seguridad, el sistema solo se puede usar en la pestaña donde iniciaste sesión.
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-primary w-100">Cerrar sesión e iniciar de nuevo</button>
        </form>
    </div>
</div>

<div class="d-lg-flex contenido-sistema">

    {{-- ===== Menú lateral (en celular se abre con el botón ☰) ===== --}}
    <aside class="offcanvas-lg offcanvas-start menu-lateral text-white" tabindex="-1" id="menuLateral">

        {{-- Marca --}}
        <div class="marca d-flex align-items-center gap-3">
            <div class="logo"><i class="bi bi-cup-hot-fill"></i></div>
            <div class="lh-sm">
                <div class="fw-bold">El Sazón</div>
                <small class="text-white-50">de María José</small>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto d-lg-none"
                    data-bs-dismiss="offcanvas" data-bs-target="#menuLateral"></button>
        </div>

        <nav class="nav flex-column">
            {{-- Panel principal --}}
            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Inicio
                </a>
            @endif

            {{-- Enlaces de cada módulo (solo los que ya existen) --}}
            @foreach ($menu as $grupo => $enlaces)
                @php
                    // El grupo "Registro" solo lo ve el administrador
                    $existentes = array_filter($enlaces, fn ($e) => Route::has($e[0]));
                    if ($grupo === 'Registro' && ! auth()->user()?->isAdmin()) {
                        $existentes = [];
                    }
                @endphp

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

            {{-- Sitio público --}}
            @if (Route::has('publico.inicio'))
                <div class="grupo">Público</div>
                <a href="{{ route('publico.inicio') }}" class="nav-link" target="_blank">
                    <i class="bi bi-globe2"></i> Ver sitio público
                </a>
            @endif
        </nav>

        {{-- Usuario conectado --}}
        @auth
            <div class="tarjeta-usuario d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="lh-sm overflow-hidden">
                    <div class="small fw-semibold text-truncate">{{ auth()->user()->name }}</div>
                    <small class="text-white-50 text-truncate d-block">
                        {{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario de consulta' }}
                    </small>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                    @csrf
                    <button class="btn btn-link btn-salir p-0" title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    {{-- ===== Contenido principal ===== --}}
    <div class="flex-grow-1 d-flex flex-column min-vh-100">

        {{-- Barra superior --}}
        <header class="barra-superior d-flex align-items-center px-3 px-lg-4 py-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none me-3"
                    data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <div class="fw-semibold" style="color: var(--vino)">@yield('title', 'Inicio')</div>
                <small class="text-secondary">{{ now()->locale('es')->isoFormat('dddd D [de] MMMM, YYYY') }}</small>
            </div>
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

            {{-- Contenido de cada pantalla --}}
            @yield('content')
        </main>

        {{-- Pie de página --}}
        <footer class="pie text-center small py-3">
            <div>
                Universidad de El Salvador · Facultad Multidisciplinaria Oriental ·
                Proyecto Integrador Ciclo II-2026
            </div>
            <div class="mt-1 nombres">
                <i class="bi bi-people-fill"></i>
                Vilma Barrios · Vilma Gutiérrez · Madelyn Martínez
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>