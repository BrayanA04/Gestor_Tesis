<?php

use Illuminate\Support\Facades\Route;

// Ruta principal - Muestra directamente el formulario
Route::get('/', function () {
    return view('tesis.registro');
});

// Puedes mantener la otra ruta por si acceso
Route::get('/tesis/registro', function () {
    return view('tesis.registro');
});