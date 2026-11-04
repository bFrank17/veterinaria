<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    /**
     * Formulario para registrar la consulta de una mascota.
     */
    public function create()
    {
        $mascotas = ['Max (Perro) - Juan Pérez', 'Luna (Gato) - María Torres', 'Rocky (Perro) - Pedro Huamán'];

        return view('veterinario.consultas.create', compact('mascotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota' => 'required|string',
            'sintomas' => 'required|string|max:1000',
            'diagnostico' => 'required|string|max:1000',
            'peso' => 'required|numeric|min:0',
            'temperatura' => 'required|numeric|between:30,45',
        ]);

        return redirect()->route('veterinario.agenda.index')
            ->with('success', 'Datos válidos. (Hito 1: la consulta aún no se guarda en la base de datos)');
    }
}
