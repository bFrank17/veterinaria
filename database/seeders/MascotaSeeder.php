<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    /**
     * Datos de prueba del módulo del cliente: mascotas y citas del propietario de prueba.
     */
    public function run(): void
    {
        $propietario = User::where('email', 'propietario@vetsystem.test')->first();
        $veterinaria = User::where('email', 'veterinario@vetsystem.test')->first();
        $veterinario2 = User::where('email', 'lmendoza@vetsystem.test')->first();

        $max = Mascota::create([
            'user_id' => $propietario->id,
            'nombre' => 'Max',
            'especie' => 'Perro',
            'raza' => 'Labrador',
            'sexo' => 'macho',
            'fecha_nacimiento' => now()->subYears(3)->format('Y-m-d'),
            'peso' => 28.5,
        ]);

        $toby = Mascota::create([
            'user_id' => $propietario->id,
            'nombre' => 'Toby',
            'especie' => 'Perro',
            'raza' => 'Mestizo',
            'sexo' => 'macho',
            'fecha_nacimiento' => now()->subYear()->format('Y-m-d'),
            'peso' => 12.0,
        ]);

        Cita::create([
            'mascota_id' => $max->id,
            'veterinario_id' => $veterinaria->id,
            'fecha' => now()->addDays(2)->format('Y-m-d'),
            'hora' => '09:00',
            'tipo' => 'Vacunación',
            'motivo' => 'Refuerzo de vacuna antirrábica',
            'estado' => 'pendiente',
        ]);

        Cita::create([
            'mascota_id' => $toby->id,
            'veterinario_id' => $veterinario2->id,
            'fecha' => now()->subDays(13)->format('Y-m-d'),
            'hora' => '16:30',
            'tipo' => 'Consulta',
            'motivo' => 'Pérdida de apetito',
            'estado' => 'atendida',
        ]);

        Cita::create([
            'mascota_id' => $max->id,
            'veterinario_id' => $veterinaria->id,
            'fecha' => now()->subDays(56)->format('Y-m-d'),
            'hora' => '10:00',
            'tipo' => 'Control',
            'motivo' => 'Control de peso',
            'estado' => 'atendida',
        ]);

        // Otro propietario con su mascota (para comprobar que cada cliente ve solo lo suyo)
        $otro = User::factory()->create([
            'name' => 'María Torres',
            'email' => 'mtorres@vetsystem.test',
            'rol' => 'propietario',
        ]);

        Mascota::factory()->create([
            'user_id' => $otro->id,
            'nombre' => 'Luna',
            'especie' => 'Gato',
            'raza' => 'Siamés',
            'sexo' => 'hembra',
        ]);
    }
}
