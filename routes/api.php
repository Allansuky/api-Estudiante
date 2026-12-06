<?php

use App\Http\Controllers\EstudianteController;
use Illuminate\Support\Facades\Route;

Route::get('/hola', function () {
    return response()->json([
        'mensaje' => 'Hola mundo desde la API de estudiantes',
        'asignatura' => 'ISC-305 Programación Web',
    ]);
});

Route::get('/estudiantes', [EstudianteController::class, 'index']);
Route::post('/estudiantes', [EstudianteController::class, 'store']);
Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])->whereNumber('id');
Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])->whereNumber('id');
Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])->whereNumber('id');
