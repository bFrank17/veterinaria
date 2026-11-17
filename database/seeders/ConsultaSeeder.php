<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Medicamento;
use App\Models\Receta;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultaSeeder extends Seeder
{
    /**
     * Crea las consultas de las citas ya atendidas y algunas citas para hoy.
     */
    public function run(): void
    {
        $diagnosticos = [
            'Control de peso' => ['Sin síntomas, control de rutina', 'Peso adecuado para su edad', 'Mantener dieta actual'],
            'Pérdida de apetito' => ['No come desde hace dos días, decaído', 'Gastritis leve', 'Dieta blanda por 5 días'],
        ];

        foreach (Cita::where('estado', 'atendida')->with('mascota')->get() as $cita) {
            [$sintomas, $diagnostico, $tratamiento] = $diagnosticos[$cita->motivo] ?? ['Revisión general', 'Paciente sano', null];

            $consulta = Consulta::forceCreate([
                'cita_id' => $cita->id,
                'mascota_id' => $cita->mascota_id,
                'veterinario_id' => $cita->veterinario_id,
                'sintomas' => $sintomas,
                'diagnostico' => $diagnostico,
                'tratamiento' => $tratamiento,
                'peso' => $cita->mascota->peso ?? 10,
                'temperatura' => 38.5,
                'created_at' => $cita->fecha,
                'updated_at' => $cita->fecha,
            ]);

            if ($cita->motivo === 'Pérdida de apetito') {
                Receta::forceCreate([
                    'codigo' => Receta::siguienteCodigo(),
                    'consulta_id' => $consulta->id,
                    'medicamento_id' => Medicamento::where('nombre', 'Metronidazol')->value('id'),
                    'dosis' => 'Media tableta',
                    'frecuencia' => 'Cada 12 horas',
                    'duracion_dias' => 5,
                    'indicaciones' => 'Dar después de las comidas',
                    'created_at' => $cita->fecha,
                    'updated_at' => $cita->fecha,
                ]);
            }
        }

        $veterinaria = User::where('email', 'veterinario@vetsystem.test')->first();

        Cita::create([
            'mascota_id' => Mascota::where('nombre', 'Luna')->value('id'),
            'veterinario_id' => $veterinaria->id,
            'fecha' => today(),
            'hora' => '10:00',
            'tipo' => 'Consulta',
            'motivo' => 'Estornudos frecuentes',
            'estado' => 'confirmada',
        ]);

        Cita::create([
            'mascota_id' => Mascota::where('nombre', 'Toby')->value('id'),
            'veterinario_id' => $veterinaria->id,
            'fecha' => today(),
            'hora' => '16:00',
            'tipo' => 'Desparasitación',
            'motivo' => 'Desparasitación trimestral',
            'estado' => 'pendiente',
        ]);
    }
}
