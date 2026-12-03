<?php

use App\Http\Controllers\Reportes\EstadosFinancierosController;
use App\Http\Controllers\Reportes\VerificacionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('admin/reportes')
    ->name('reportes.')
    ->group(function () {
        Route::get('/estado-resultados', [EstadosFinancierosController::class, 'estadoResultados'])
            ->name('resultados');

        Route::get('/balance-general', [EstadosFinancierosController::class, 'balanceGeneral'])
            ->name('balance');

        Route::match(['get', 'post'], '/verificacion', [VerificacionController::class, 'index'])
            ->name('verificacion');
    });