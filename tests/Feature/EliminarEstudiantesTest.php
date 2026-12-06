<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EliminarEstudiantesTest extends TestCase
{
    use RefreshDatabase;

    public function test_elimina_un_estudiante_y_responde_404_si_no_existe(): void
    {
        $estudiante = Estudiante::create([
            'numero_cuenta' => '20240000001',
            'nombre' => 'Estudiante de prueba',
            'correo' => 'prueba@example.test',
            'fecha_nacimiento' => '2000-01-01',
        ]);

        $this->deleteJson('/api/estudiantes/'.$estudiante->id)->assertNoContent();
        $this->assertDatabaseMissing('estudiantes', ['id' => $estudiante->id]);
        $this->deleteJson('/api/estudiantes/'.$estudiante->id)->assertNotFound();
    }
}
