<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrearEstudiantesTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_un_estudiante_y_valida_datos_duplicados(): void
    {
        $datos = [
            'numero_cuenta' => '20240000001',
            'nombre' => 'Estudiante de prueba',
            'correo' => 'prueba@example.test',
            'fecha_nacimiento' => '2000-01-01',
        ];

        $this->postJson('/api/estudiantes', $datos)->assertCreated()->assertJsonFragment(['nombre' => $datos['nombre']]);
        $this->assertDatabaseHas('estudiantes', ['numero_cuenta' => $datos['numero_cuenta']]);
        $this->postJson('/api/estudiantes', $datos)->assertUnprocessable()->assertJsonValidationErrors(['numero_cuenta', 'correo']);
        $this->postJson('/api/estudiantes', [])->assertUnprocessable()->assertJsonValidationErrors(['numero_cuenta', 'nombre', 'correo', 'fecha_nacimiento']);
    }
}
