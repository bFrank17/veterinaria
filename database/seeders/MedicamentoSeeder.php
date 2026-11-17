<?php

namespace Database\Seeders;

use App\Models\Medicamento;
use Illuminate\Database\Seeder;

class MedicamentoSeeder extends Seeder
{
    public function run(): void
    {
        $medicamentos = [
            ['nombre' => 'Amoxicilina', 'presentacion' => 'Tabletas 250 mg', 'stock' => 120],
            ['nombre' => 'Meloxicam', 'presentacion' => 'Suspensión oral 1.5 mg/ml', 'stock' => 35],
            ['nombre' => 'Ivermectina', 'presentacion' => 'Inyectable 1 %', 'stock' => 8],
            ['nombre' => 'Praziquantel', 'presentacion' => 'Tabletas 50 mg', 'stock' => 64],
            ['nombre' => 'Vacuna antirrábica', 'presentacion' => 'Frasco 1 dosis', 'stock' => 40],
            ['nombre' => 'Metronidazol', 'presentacion' => 'Tabletas 500 mg', 'stock' => 50],
        ];

        foreach ($medicamentos as $medicamento) {
            Medicamento::create($medicamento);
        }
    }
}
