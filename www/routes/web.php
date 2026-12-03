<?php

use Illuminate\Support\Facades\Route;

// La ruta principal '/' es atendida por publico.inicio en publico.php
// Route::get('/', fn () => redirect()->route('login'));

// Rutas de cada módulo
require __DIR__.'/captura.php';
require __DIR__.'/analisis.php';
require __DIR__.'/reportes.php';
require __DIR__.'/publico.php';
