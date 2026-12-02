<?php

use App\Http\Controllers\Analisis\AccountingController;
use App\Http\Controllers\Analisis\EconomicController;
use Illuminate\Support\Facades\Route;

// Módulo Análisis: lo ven admin y usuario (solo pide sesión iniciada)
Route::middleware('auth')
    ->prefix('admin/analisis')
    ->name('analisis.')
    ->group(function () {
        Route::get('mayor', [AccountingController::class, 'mayor'])->name('mayor');

        Route::get('balanza', [AccountingController::class, 'balanza'])->name('balanza');

        Route::get('costos', [AccountingController::class, 'costos'])->name('costos');
  
    });

    