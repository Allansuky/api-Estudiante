<?php

use Illuminate\Support\Facades\Route;

Route::get('/hola', function () {
    return response()->json([
        'mensaje' => 'Hola mundo desde la API de estudiantes',
        'asignatura' => 'ISC-305 Programación Web',
    ]);
});
