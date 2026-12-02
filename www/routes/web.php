<?php

use Illuminate\Support\Facades\Route;

// Por ahora la página principal manda al login
Route::get('/', fn () => redirect()->route('login'));

// Rutas de cada módulo
require __DIR__.'/captura.php';
// require __DIR__.'/analisis.php';
// require __DIR__.'/reportes.php';
// require __DIR__.'/publico.php';

require __DIR__.'/analisis.php';
