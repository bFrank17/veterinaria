<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    /**
     * Mascotas del propietario (datos de ejemplo).
     */
    public function index()
    {
        $mascotas = [
            ['nombre' => 'Max', 'especie' => 'Perro', 'raza' => 'Labrador', 'sexo' => 'Macho', 'edad' => '3 años', 'proxima_vacuna' => '12/11/2026'],
            ['nombre' => 'Toby', 'especie' => 'Perro', 'raza' => 'Mestizo', 'sexo' => 'Macho', 'edad' => '1 año', 'proxima_vacuna' => '20/12/2026'],
        ];

        return view('propietario.mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        $especies = ['Perro', 'Gato', 'Ave', 'Conejo', 'Otro'];

        return view('propietario.mascotas.create', compact('especies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:80',
            'especie' => 'required|string',
            'raza' => 'nullable|string|max:80',
            'sexo' => 'required|in:macho,hembra',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'peso' => 'nullable|numeric|min:0',
        ]);

        return redirect()->route('propietario.mascotas.index')
            ->with('success', 'Datos válidos. (Hito 1: la mascota aún no se guarda en la base de datos)');
    }
}
