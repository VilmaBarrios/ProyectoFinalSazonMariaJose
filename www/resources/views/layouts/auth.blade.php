<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
        /* Colores del comedor */
        :root {
            --vino: #7a1f2b;
            --rojo: #c0392b;
            --naranja: #e67e22;
            --amarillo: #f5b82e;
            --amarillo-oscuro: #e0a015;
            --gris: #3f3f46;
            --fondo: #f5f4f2;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: var(--fondo);
        }

        /* Panel izquierdo con la marca */
        .panel-marca {
            background: linear-gradient(145deg, var(--vino) 0%, var(--rojo) 70%, var(--naranja) 100%);
            position: relative;
            overflow: hidden;
        }
        .panel-marca::before,
        .panel-marca::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
        }
        .panel-marca::before { width: 420px; height: 420px; top: -140px; right: -140px; }
        .panel-marca::after  { width: 300px; height: 300px; bottom: -100px; left: -100px; }

        .logo {
            width: 64px;
            height: 64px;
            border-radius: 1rem;
            background: var(--vino);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        /* En el panel rojo el logo va transparente */
        .panel-marca .logo {
            background: rgba(255, 255, 255, .15);
        }

        .marca-titulo {
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1.1;
        }
        .marca-titulo span { color: var(--amarillo); }

        .funcion {
            display: flex;
            gap: .9rem;
            align-items: flex-start;
            margin-bottom: 1.1rem;
        }
        .funcion i {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: .75rem;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* Formulario */
        .caja-form { max-width: 420px; }
        .titulo-form { color: var(--vino); }
        .form-control {
            padding: .7rem 1rem;
            border-color: #dcdcdc;
        }
        .form-control:focus {
            border-color: var(--naranja);
            box-shadow: 0 0 0 .2rem rgba(230, 126, 34, .2);
        }
        .input-group-text {
            background: #fff;
            border-color: #dcdcdc;
            color: var(--gris);
        }
        .ver-clave { cursor: pointer; }

        .btn-principal {
            background: var(--amarillo);
            color: var(--vino);
            font-weight: 600;
            padding: .75rem;
            border-radius: .65rem;
            transition: all .2s;
        }
        .btn-principal:hover {
            background: var(--amarillo-oscuro);
            color: var(--vino);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(224, 160, 21, .35);
        }
        .form-check-input:checked {
            background-color: var(--naranja);
            border-color: var(--naranja);
        }
        .enlace {
            color: var(--rojo);
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row min-vh-100">

        {{-- Panel de la marca (solo en pantalla grande) --}}
        <div class="col-lg-6 panel-marca text-white d-none d-lg-flex flex-column justify-content-between p-5">
            <div class="d-flex align-items-center gap-3 position-relative">
                <div class="logo"><i class="bi bi-cup-hot-fill"></i></div>
                <div>
                    <div class="fw-semibold">Comedor</div>
                    <small class="text-white-50">San Miguel, El Salvador</small>
                </div>
            </div>

            <div class="position-relative">
                <div class="marca-titulo mb-3">El Sazón de<br><span>María José</span></div>
                <p class="text-white-50 mb-5">Sistema contable y de apoyo a la decisión de inversión.</p>

                <div class="funcion">
                    <i class="bi bi-journal-check"></i>
                    <div>
                        <div class="fw-semibold">Registro contable</div>
                        <small class="text-white-50">Partida doble, Libro Mayor y Balanza de Comprobación.</small>
                    </div>
                </div>
                <div class="funcion">
                    <i class="bi bi-graph-up-arrow"></i>
                    <div>
                        <div class="fw-semibold">Evaluación de inversión</div>
                        <small class="text-white-50">VPN, TIR, CAUE, B/C y depreciación automáticos.</small>
                    </div>
                </div>
                <div class="funcion">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <div class="fw-semibold">Datos verificados</div>
                        <small class="text-white-50">Cada cifra enlazada a su factura o cotización.</small>
                    </div>
                </div>
            </div>

            <small class="text-white-50 position-relative">
                Universidad de El Salvador · Facultad Multidisciplinaria Oriental
            </small>
        </div>

        {{-- Formulario --}}
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
            <div class="caja-form w-100">

                {{-- Marca pequeña (solo en celular) --}}
                <div class="d-lg-none text-center mb-4">
                    <div class="logo mx-auto mb-2"><i class="bi bi-cup-hot-fill"></i></div>
                    <div class="fw-bold fs-5">El Sazón de María José</div>
                </div>

                @yield('form')

                <p class="text-center small text-secondary mt-4 mb-0">Proyecto Integrador · Ciclo II-2026</p>
            </div>
        </div>

    </div>
</div>

<script>
    // Botón del ojo: muestra u oculta la contraseña
    document.querySelectorAll('.ver-clave').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const campo = document.getElementById(this.dataset.campo);
            const icono = this.querySelector('i');
            const oculta = campo.type === 'password';

            campo.type = oculta ? 'text' : 'password';
            icono.className = oculta ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
</body>
</html>