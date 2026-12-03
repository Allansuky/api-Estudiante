<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultarEstudiantesTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_y_consulta_estudiantes(): void
    {
        $estudiante = Estudiante::create([
            'numero_cuenta' => '20240000001',
            'nombre' => 'Estudiante de prueba',
            'correo' => 'prueba@example.test',
            'fecha_nacimiento' => '2000-01-01',
        ]);

        $this->getJson('/api/estudiantes')->assertOk()->assertJsonFragment(['numero_cuenta' => '20240000001']);
        $this->getJson('/api/estudiantes/'.$estudiante->id)->assertOk()->assertJsonFragment(['nombre' => 'Estudiante de prueba']);
        $this->getJson('/api/estudiantes/999999')->assertNotFound();
    }
}
