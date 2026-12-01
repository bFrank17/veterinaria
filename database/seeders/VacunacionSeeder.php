<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\User;
use App\Models\Vacunacion;
use Illuminate\Database\Seeder;

class VacunacionSeeder extends Seeder
{
    /**
     * Vacunas de ejemplo. La de Max vence en dos días para probar los recordatorios.
     */
    public function run(): void
    {
        $veterinaria = User::where('email', 'veterinario@vetsystem.test')->value('id');

        Vacunacion::create([
            'mascota_id' => Mascota::where('nombre', 'Max')->value('id'),
            'veterinario_id' => $veterinaria,
            'tipo' => 'vacuna',
            'producto' => 'Vacuna antirrábica',
            'fecha_aplicacion' => now()->subYear()->addDays(2)->format('Y-m-d'),
            'proxima_dosis' => now()->addDays(2)->format('Y-m-d'),
        ]);

        Vacunacion::create([
            'mascota_id' => Mascota::where('nombre', 'Toby')->value('id'),
            'veterinario_id' => $veterinaria,
            'tipo' => 'desparasitacion',
            'producto' => 'Praziquantel 50 mg',
            'fecha_aplicacion' => now()->subMonths(2)->format('Y-m-d'),
            'proxima_dosis' => now()->addMonth()->format('Y-m-d'),
        ]);

        Vacunacion::create([
            'mascota_id' => Mascota::where('nombre', 'Luna')->value('id'),
            'veterinario_id' => $veterinaria,
            'tipo' => 'vacuna',
            'producto' => 'Triple felina',
            'fecha_aplicacion' => now()->subMonths(5)->format('Y-m-d'),
            'proxima_dosis' => now()->addMonths(7)->format('Y-m-d'),
        ]);
    }
}
