<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Crea un usuario de prueba por cada tipo de usuario.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador VetSystem',
            'email' => 'admin@vetsystem.test',
            'rol' => 'administrador',
        ]);

        User::factory()->create([
            'name' => 'Dra. Carla Ramírez',
            'email' => 'veterinario@vetsystem.test',
            'rol' => 'veterinario',
        ]);

        User::factory()->create([
            'name' => 'Dr. Luis Mendoza',
            'email' => 'lmendoza@vetsystem.test',
            'rol' => 'veterinario',
        ]);

        User::factory()->create([
            'name' => 'Juan Pérez',
            'email' => 'propietario@vetsystem.test',
            'rol' => 'propietario',
        ]);
    }
}
