<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    /**
     * Recetas emitidas (datos de ejemplo).
     */
    public function index()
    {
        $recetas = [
            ['codigo' => 'REC-0001', 'fecha' => '03/11/2026', 'mascota' => 'Max', 'medicamento' => 'Amoxicilina 250 mg', 'indicaciones' => '1 tableta cada 12 h por 7 días'],
            ['codigo' => 'REC-0002', 'fecha' => '04/11/2026', 'mascota' => 'Luna', 'medicamento' => 'Meloxicam 1.5 mg/ml', 'indicaciones' => '0.5 ml cada 24 h por 3 días'],
            ['codigo' => 'REC-0003', 'fecha' => '05/11/2026', 'mascota' => 'Toby', 'medicamento' => 'Praziquantel 50 mg', 'indicaciones' => 'Dosis única'],
        ];

        return view('veterinario.recetas.index', compact('recetas'));
    }

    public function create()
    {
        $mascotas = ['Max (Perro)', 'Luna (Gato)', 'Rocky (Perro)'];
        $medicamentos = ['Amoxicilina 250 mg', 'Meloxicam 1.5 mg/ml', 'Ivermectina 1 %', 'Praziquantel 50 mg'];

        return view('veterinario.recetas.create', compact('mascotas', 'medicamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota' => 'required|string',
            'medicamento' => 'required|string',
            'dosis' => 'required|string|max:100',
            'frecuencia' => 'required|string|max:100',
            'duracion' => 'required|integer|min:1',
            'indicaciones' => 'nullable|string|max:500',
        ]);

        return redirect()->route('veterinario.recetas.index')
            ->with('success', 'Datos válidos. (Hito 1: la receta aún no se guarda en la base de datos)');
    }
}
