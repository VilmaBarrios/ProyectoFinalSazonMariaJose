<?php

use App\Http\Controllers\Analisis\EconomicoController;
use App\Http\Controllers\Analisis\ServicioContableController;
use Illuminate\Support\Facades\Route;

// Rutas del módulo de análisis, las pueden ver el admin y el usuario
Route::middleware('auth')
    ->prefix('admin/analisis')
    ->name('analisis.')
    ->group(function () {
        Route::get('mayor', [ServicioContableController::class, 'mayor'])->name('mayor');
        Route::get('balanza', [ServicioContableController::class, 'balanza'])->name('balanza');
        Route::get('costos', [ServicioContableController::class, 'costos'])->name('costos');

        Route::get('evaluacion', [EconomicoController::class, 'index'])->name('evaluacion');
        // La de json va antes para que no la confunda con un id
        Route::get('evaluacion/json', [EconomicoController::class, 'json'])->name('evaluacion.json');
        Route::get('evaluacion/{alternativa}', [EconomicoController::class, 'show'])->name('evaluacion.show');
    });