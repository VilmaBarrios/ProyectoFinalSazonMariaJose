<?php

use App\Http\Controllers\Captura\AuthController;
use App\Http\Controllers\Captura\DashboardController;
use App\Http\Controllers\Captura\JournalEntryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Captura\AlternativeController;
use App\Http\Controllers\Captura\EvidenceController;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1') // máximo 5 intentos por minuto
        ->name('login.entrar');

    Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])
        ->middleware('throttle:5,1')
        ->name('registro.guardar');
});

// Para cualquier usuario que inició sesión
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');
});

// Solo administradores: formularios de captura
Route::middleware(['auth', 'admin'])->prefix('admin/captura')->name('captura.')->group(function () {
    Route::resource('partidas', JournalEntryController::class)
        ->parameters(['partidas' => 'partida']);

    Route::resource('alternativas', AlternativeController::class)
        ->parameters(['alternativas' => 'alternativa']);

        Route::resource('evidencias', EvidenceController::class)
        ->except(['show'])
        ->parameters(['evidencias' => 'evidencia']);
});
