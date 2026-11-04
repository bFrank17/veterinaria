<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;

class AgendaController extends Controller
{
    /**
     * Agenda del día del veterinario (datos de ejemplo).
     */
    public function index()
    {
        $citas = [
            ['hora' => '09:00', 'mascota' => 'Max', 'especie' => 'Perro', 'propietario' => 'Juan Pérez', 'tipo' => 'Consulta', 'estado' => 'Confirmada'],
            ['hora' => '09:30', 'mascota' => 'Luna', 'especie' => 'Gato', 'propietario' => 'María Torres', 'tipo' => 'Vacunación', 'estado' => 'Confirmada'],
            ['hora' => '10:30', 'mascota' => 'Rocky', 'especie' => 'Perro', 'propietario' => 'Pedro Huamán', 'tipo' => 'Cirugía', 'estado' => 'Pendiente'],
            ['hora' => '11:30', 'mascota' => 'Nala', 'especie' => 'Gato', 'propietario' => 'Rosa Ccori', 'tipo' => 'Control', 'estado' => 'Atendida'],
            ['hora' => '15:00', 'mascota' => 'Toby', 'especie' => 'Perro', 'propietario' => 'Juan Pérez', 'tipo' => 'Desparasitación', 'estado' => 'Pendiente'],
        ];

        return view('veterinario.agenda.index', compact('citas'));
    }
}
