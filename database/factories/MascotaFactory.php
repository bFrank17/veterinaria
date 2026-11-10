<?php

namespace Database\Factories;

use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mascota>
 */
class MascotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nombre' => fake()->randomElement(['Max', 'Luna', 'Rocky', 'Nala', 'Toby', 'Kira', 'Simba', 'Lola']),
            'especie' => fake()->randomElement(['Perro', 'Gato']),
            'raza' => fake()->randomElement(['Mestizo', 'Labrador', 'Siamés', 'Persa', 'Schnauzer']),
            'sexo' => fake()->randomElement(['macho', 'hembra']),
            'fecha_nacimiento' => fake()->dateTimeBetween('-10 years', '-3 months')->format('Y-m-d'),
            'peso' => fake()->randomFloat(2, 2, 35),
        ];
    }
}
