<?php

namespace Database\Factories;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mascota_id' => Mascota::factory(),
            'veterinario_id' => User::factory()->state(['rol' => 'veterinario']),
            'fecha' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'hora' => fake()->randomElement(['09:00', '10:00', '11:00', '15:00', '16:00']),
            'tipo' => fake()->randomElement(Cita::TIPOS),
            'motivo' => fake()->randomElement(['Control anual', 'Vacuna antirrábica', 'Revisión de piel', 'Desparasitación']),
            'estado' => 'pendiente',
        ];
    }
}
