<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    /**
     * Catálogo de medicamentos (datos de ejemplo).
     */
    public function index()
    {
        $medicamentos = [
            ['id' => 1, 'nombre' => 'Amoxicilina', 'presentacion' => 'Tabletas 250 mg', 'stock' => 120],
            ['id' => 2, 'nombre' => 'Meloxicam', 'presentacion' => 'Suspensión oral 1.5 mg/ml', 'stock' => 35],
            ['id' => 3, 'nombre' => 'Ivermectina', 'presentacion' => 'Inyectable 1 %', 'stock' => 18],
            ['id' => 4, 'nombre' => 'Praziquantel', 'presentacion' => 'Tabletas 50 mg', 'stock' => 64],
            ['id' => 5, 'nombre' => 'Vacuna antirrábica', 'presentacion' => 'Frasco 1 dosis', 'stock' => 40],
        ];

        return view('admin.medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('admin.medicamentos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'presentacion' => 'required|string|max:120',
            'stock' => 'required|integer|min:0',
        ]);

        return redirect()->route('admin.medicamentos.index')
            ->with('success', 'Datos válidos. (Hito 1: el medicamento aún no se guarda en la base de datos)');
    }
}
