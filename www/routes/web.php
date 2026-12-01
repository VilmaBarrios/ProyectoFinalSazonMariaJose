<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//prueba
Route::view('/prueba-layout', 'prueba');