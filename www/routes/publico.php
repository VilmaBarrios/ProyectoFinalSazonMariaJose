<?php

use App\Http\Controllers\Publico\PublicoController;
use Illuminate\Support\Facades\Route;

// Grupo de rutas públicas (no requieren iniciar sesión) con prefijo de nombre 'publico.'
Route::name('publico.')->group(function () {
    // Portada principal del sitio
    Route::get('/', [PublicoController::class, 'inicio'])->name('inicio');

    // Resumen ejecutivo de estados financieros
    Route::get('/resumen-financiero', [PublicoController::class, 'resumen'])->name('resumen');

    // Comparativa económica de equipamiento (Nuevo vs Usado)
    Route::get('/comparativa-equipos', [PublicoController::class, 'comparativa'])->name('comparativa');

    // Repositorio y buscador de documentos de respaldo
    Route::get('/evidencias', [PublicoController::class, 'evidencias'])->name('evidencias');
});