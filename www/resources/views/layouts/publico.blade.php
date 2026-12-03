<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · El Sazón de María José</title>

    {{-- Bootstrap 5.3, íconos y tipografía Poppins (misma identidad visual del sistema administrativo) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Paleta de colores institucional del comedor */
        :root {
            --vino: #7a1f2b;
            --rojo: #c0392b;
            --naranja: #e67e22;
            --amarillo: #f5b82e;
            --amarillo-oscuro: #e0a015;
            --amarillo-suave: #fff3d6;
            --gris: #3f3f46;
            --fondo: #f5f4f2;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--fondo);
            color: #3a3a3a;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Barra de navegación superior con degradado vino-rojo */
        .navbar-publica {
            background-image: linear-gradient(90deg, var(--vino) 0%, var(--rojo) 100%);
            border-bottom: 3px solid var(--naranja);
        }

        .navbar-publica .nav-link {
            color: rgba(255, 255, 255, .88);
            font-weight: 500;
            border-radius: .5rem;
            padding: .45rem .85rem;
        }

        /* Resalta la pestaña activa o al pasar el cursor */
        .navbar-publica .nav-link:hover,
        .navbar-publica .nav-link.active {
            background: rgba(255, 255, 255, .16);
            color: #fff;
        }

        /* Botón principal amarillo con texto color vino */
        .btn-amarillo {
            background: var(--amarillo);
            border-color: var(--amarillo);
            color: var(--vino);
            font-weight: 600;
        }

        .btn-amarillo:hover {
            background: var(--amarillo-oscuro);
            border-color: var(--amarillo-oscuro);
            color: var(--vino);
        }

        .card {
            border: none;
            border-radius: .9rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .table thead th {
            background: var(--amarillo-suave);
            color: var(--vino);
        }

        h1, h2, h3, .text-vino {
            color: var(--vino);
        }

        /* Pie de página institucional fijo al fondo */
        .pie {
            margin-top: auto;
            background: var(--gris);
            color: rgba(255, 255, 255, .78);
            border-top: 3px solid var(--naranja);
        }

        .pie .nombres {
            color: var(--amarillo);
            font-weight: 500;
        }
    </style>
</head>
<body>

{{-- Barra de navegación pública superior --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-publica sticky-top">
    <div class="container">
        {{-- Logotipo y nombre del comedor --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('publico.inicio') }}">
            <span class="badge bg-white text-danger p-2 rounded-3">
                <i class="bi bi-cup-hot-fill" style="color: var(--vino)"></i>
            </span>
            <span>El Sazón de María José</span>
        </a>

        {{-- Botón hamburguesa para pantallas móviles --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublico">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Enlaces a las 4 secciones del portal público --}}
        <div class="collapse navbar-collapse" id="navPublico">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('publico.inicio') ? 'active' : '' }}"
                       href="{{ route('publico.inicio') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('publico.resumen') ? 'active' : '' }}"
                       href="{{ route('publico.resumen') }}">Resumen Financiero</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('publico.comparativa') ? 'active' : '' }}"
                       href="{{ route('publico.comparativa') }}">Equipo Nuevo vs Usado</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('publico.evidencias') ? 'active' : '' }}"
                       href="{{ route('publico.evidencias') }}">Evidencias</a>
                </li>
            </ul>

            {{-- Botón de acceso al panel privado (cambia si el usuario ya inició sesión) --}}
            <div class="d-flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-amarillo btn-sm">
                        <i class="bi bi-speedometer2"></i> Ir al Sistema
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-amarillo btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- Contenedor donde se renderiza el contenido de cada página pública --}}
<main class="container py-4">
    @yield('content')
</main>

{{-- Pie de página con créditos universitarios y del equipo --}}
<footer class="pie text-center small py-3">
    <div class="container">
        <div>
            Universidad de El Salvador · Facultad Multidisciplinaria Oriental ·
            Proyecto Integrador Ciclo II-2026
        </div>
        <div class="mt-1 nombres">
            <i class="bi bi-people-fill"></i>
            Vilma Barrios · Vilma Gutiérrez · Madelyn Martínez
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>