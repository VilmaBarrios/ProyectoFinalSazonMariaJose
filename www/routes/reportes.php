<?php

use App\Http\Controllers\Reportes\EstadosFinancierosController;
use App\Http\Controllers\Reportes\VerificacionController;
use Illuminate\Support\Facades\Route;

// Grupo de rutas protegidas por autenticación bajo el prefijo '/admin/reportes'
Route::middleware('auth')
    ->prefix('admin/reportes')
    ->name('reportes.')
    ->group(function () {
        // Consulta del Estado de Resultados Integral
        Route::get('/estado-resultados', [EstadosFinancierosController::class, 'estadoResultados'])
            ->name('resultados');

        // Consulta del Balance General Final
        Route::get('/balance-general', [EstadosFinancierosController::class, 'balanceGeneral'])
            ->name('balance');

        // Auditoría y verificación cruzada de indicadores (soporta carga inicial GET y cálculo POST)
        Route::match(['get', 'post'], '/verificacion', [VerificacionController::class, 'index'])
            ->name('verificacion');
    });