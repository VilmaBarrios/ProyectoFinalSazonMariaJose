{{-- Hereda la plantilla pública (sin menú lateral administrativo) --}}
@extends('layouts.publico')

@section('title', 'Inicio')

@section('content')
{{-- Banner principal de bienvenida del comedor --}}
<div class="card p-4 p-lg-5 mb-4 text-white" style="background-image: linear-gradient(135deg, var(--vino) 0%, var(--rojo) 100%);">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-2">Transparencia y Gestión Financiera</span>
            <h1 class="display-6 fw-bold text-white mb-3">Comedor "El Sazón de María José"</h1>
            <p class="lead mb-4 text-white-50">
                Portal público de consulta de resultados contables, evaluación económica de alternativas de equipamiento
                y respaldo documental de operaciones del comedor.
            </p>
            {{-- Botones de acceso rápido a las secciones principales --}}
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('publico.resumen') }}" class="btn btn-amarillo">
                    <i class="bi bi-bar-chart-line"></i> Ver Resumen Financiero
                </a>
                <a href="{{ route('publico.comparativa') }}" class="btn btn-outline-light">
                    <i class="bi bi-sliders"></i> Equipo Nuevo vs. Usado
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-center">
            <div class="p-4 rounded-4" style="background: rgba(255,255,255,.12);">
                <i class="bi bi-cup-hot-fill display-1 text-warning"></i>
                <div class="mt-2 fw-semibold">Calidad y tradición en cada platillo</div>
            </div>
        </div>
    </div>
</div>

{{-- Tarjetas informativas que resumen los 3 ejes del portal público --}}
<div class="row g-4">
    {{-- Tarjeta 1: Resumen contable --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="fs-2 mb-2" style="color: var(--vino)"><i class="bi bi-receipt"></i></div>
            <h5 class="fw-bold">Resumen Contable</h5>
            <p class="text-secondary small mb-3">
                Consulta los ingresos, costos de producción, gastos operativos y situación patrimonial del periodo.
            </p>
            <a href="{{ route('publico.resumen') }}" class="mt-auto fw-semibold text-decoration-none" style="color: var(--naranja)">
                Explorar indicadores <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    {{-- Tarjeta 2: Evaluación económica de alternativas --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="fs-2 mb-2" style="color: var(--vino)"><i class="bi bi-graph-up-arrow"></i></div>
            <h5 class="fw-bold">Evaluación de Inversión</h5>
            <p class="text-secondary small mb-3">
                Comparativa técnica entre {{ $totalAlternativas }} alternativas de equipo mediante VPN, TIR, CAUE y Relación B/C.
            </p>
            <a href="{{ route('publico.comparativa') }}" class="mt-auto fw-semibold text-decoration-none" style="color: var(--naranja)">
                Ver comparativa <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    {{-- Tarjeta 3: Archivo documental de evidencias --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="fs-2 mb-2" style="color: var(--vino)"><i class="bi bi-folder-check"></i></div>
            <h5 class="fw-bold">Archivo de Evidencias</h5>
            <p class="text-secondary small mb-3">
                Acceso directo a {{ $totalEvidencias }} documentos de respaldo: facturas, cotizaciones, recibos y anexos.
            </p>
            <a href="{{ route('publico.evidencias') }}" class="mt-auto fw-semibold text-decoration-none" style="color: var(--naranja)">
                Buscar documentos <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection