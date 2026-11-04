<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Citas del propietario (datos de ejemplo).
     */
    public function index()
    {
        $citas = [
            ['fecha' => '12/11/2026', 'hora' => '09:00', 'mascota' => 'Max', 'tipo' => 'Vacunación', 'veterinario' => 'Dra. Carla Ramírez', 'estado' => 'Pendiente'],
            ['fecha' => '28/10/2026', 'hora' => '16:30', 'mascota' => 'Toby', 'tipo' => 'Consulta', 'veterinario' => 'Dr. Luis Mendoza', 'estado' => 'Atendida'],
            ['fecha' => '15/09/2026', 'hora' => '10:00', 'mascota' => 'Max', 'tipo' => 'Control', 'veterinario' => 'Dra. Carla Ramírez', 'estado' => 'Atendida'],
        ];

        return view('propietario.citas.index', compact('citas'));
    }

    public function create()
    {
        $mascotas = ['Max', 'Toby'];
        $tipos = ['Consulta', 'Control', 'Vacunación', 'Desparasitación', 'Cirugía'];

        return view('propietario.citas.create', compact('mascotas', 'tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota' => 'required|string',
            'tipo' => 'required|string',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
        ]);

        return redirect()->route('propietario.citas.index')
            ->with('success', 'Datos válidos. (Hito 1: la cita aún no se guarda en la base de datos)');
    }
}
