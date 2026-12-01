@extends('layouts.app')
@section('title', 'Vista de prueba')

@section('content')
    <h1 class="h4 mb-3">Bienvenido al sistema</h1>

    {{-- Tarjetas de ejemplo --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-secondary">Ventas del mes</small>
                <div class="fs-4 fw-bold">$6,480.00</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-secondary">Costo de producción</small>
                <div class="fs-4 fw-bold">$3,583.00</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-secondary">Utilidad neta</small>
                <div class="fs-4 fw-bold text-success">$2,777.00</div>
            </div>
        </div>
    </div>

    {{-- Tabla de ejemplo --}}
    <div class="card p-3">
        <table class="table table-sm mb-0">
            <thead><tr><th>Cuenta</th><th class="text-end">Debe</th><th class="text-end">Haber</th></tr></thead>
            <tbody>
                <tr><td>Efectivo</td><td class="text-end">$6,580.00</td><td class="text-end">$3,703.00</td></tr>
                <tr><td>Ventas</td><td class="text-end"></td><td class="text-end">$6,480.00</td></tr>
            </tbody>
        </table>
    </div>

    <button class="btn btn-primary mt-3">Botón de ejemplo</button>
@endsection
