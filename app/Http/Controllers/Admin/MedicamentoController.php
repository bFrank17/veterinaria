<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar'));

        $medicamentos = Medicamento::when($buscar, fn ($q) => $q->where('nombre', 'like', '%'.$buscar.'%'))
            ->withCount('recetas')
            ->orderBy('nombre')
            ->get();

        return view('admin.medicamentos.index', compact('medicamentos', 'buscar'));
    }

    public function create()
    {
        return view('admin.medicamentos.create');
    }

    public function store(Request $request)
    {
        $medicamento = Medicamento::create($request->validate($this->reglas()));

        return redirect()->route('admin.medicamentos.index')
            ->with('success', 'Medicamento '.$medicamento->nombre.' registrado.');
    }

    public function edit(Medicamento $medicamento)
    {
        return view('admin.medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, Medicamento $medicamento)
    {
        $medicamento->update($request->validate($this->reglas()));

        return redirect()->route('admin.medicamentos.index')
            ->with('success', 'Medicamento '.$medicamento->nombre.' actualizado.');
    }

    /**
     * Elimina el medicamento solo si no aparece en ninguna receta.
     */
    public function destroy(Medicamento $medicamento)
    {
        if ($medicamento->estaEnUso()) {
            return back()->withErrors(['medicamento' => 'No se puede eliminar '.$medicamento->nombre.' porque ya figura en recetas.']);
        }

        $medicamento->delete();

        return back()->with('success', 'Medicamento eliminado.');
    }

    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:120',
            'presentacion' => 'required|string|max:120',
            'stock' => 'required|integer|min:0|max:100000',
        ];
    }
}
