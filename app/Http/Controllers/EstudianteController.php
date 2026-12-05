<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Estudiante::orderBy('id')->get());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(Estudiante::findOrFail($id));
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'numero_cuenta' => ['required', 'string', 'max:255', 'unique:estudiantes,numero_cuenta'],
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:255', 'unique:estudiantes,correo'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ]);

        return response()->json(Estudiante::create($datos), 201);
    }
}
