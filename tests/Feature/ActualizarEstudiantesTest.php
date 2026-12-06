<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActualizarEstudiantesTest extends TestCase
{
    use RefreshDatabase;

    public function test_actualiza_y_valida_los_datos_de_un_estudiante(): void
    {
        $datos = [
            'numero_cuenta' => '20240000001',
            'nombre' => 'Estudiante inicial',
            'correo' => 'primero@example.test',
            'fecha_nacimiento' => '2000-01-01',
        ];
        $estudiante = Estudiante::create($datos);
        Estudiante::create([
            'numero_cuenta' => '20240000002',
            'nombre' => 'Otro estudiante',
            'correo' => 'otro@example.test',
            'fecha_nacimiento' => '2001-01-01',
        ]);

        $datos['nombre'] = 'Nombre actualizado';
        $this->putJson('/api/estudiantes/'.$estudiante->id, $datos)->assertOk()->assertJsonFragment(['nombre' => 'Nombre actualizado']);
        $this->assertDatabaseHas('estudiantes', ['id' => $estudiante->id, 'nombre' => 'Nombre actualizado']);

        $datos['numero_cuenta'] = '20240000002';
        $datos['correo'] = 'otro@example.test';
        $this->putJson('/api/estudiantes/'.$estudiante->id, $datos)->assertUnprocessable()->assertJsonValidationErrors(['numero_cuenta', 'correo']);
        $this->putJson('/api/estudiantes/999999', $datos)->assertNotFound();
    }
}
