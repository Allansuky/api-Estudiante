<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UsuarioApiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioApiSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_un_usuario_de_prueba_sin_duplicarlo(): void
    {
        $this->seed(UsuarioApiSeeder::class);
        $this->seed(UsuarioApiSeeder::class);

        $usuario = User::where('email', 'admin@estudiantes.test')->sole();
        $this->assertTrue(Hash::check('12345678', $usuario->password));
    }
}
