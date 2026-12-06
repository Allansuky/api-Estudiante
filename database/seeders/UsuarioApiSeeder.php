<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@estudiantes.test'],
            ['name' => 'Administrador de prueba', 'password' => Hash::make('12345678')],
        );
    }
}
