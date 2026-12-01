<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Consulta;
use App\Models\Medicamento;
use App\Models\Receta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index(Request $request)
    {
        $recetas = Receta::listarDelVeterinario($request->user()->id);

        return view('veterinario.recetas.index', compact('recetas'));
    }

    public function create(Request $request, Consulta $consulta)
    {
        $this->verificarConsulta($request, $consulta);

        $consulta->load('mascota');
        $medicamentos = Medicamento::orderBy('nombre')->get();

        return view('veterinario.recetas.create', compact('consulta', 'medicamentos'));
    }

    /**
     * Emite una receta para la consulta y descuenta una unidad del stock.
     */
    public function store(Request $request, Consulta $consulta)
    {
        $this->verificarConsulta($request, $consulta);

        $datos = $request->validate([
            'medicamento_id' => 'required|integer|exists:medicamentos,id',
            'dosis' => 'required|string|max:100',
            'frecuencia' => 'required|string|max:100',
            'duracion_dias' => 'required|integer|min:1|max:365',
            'indicaciones' => 'nullable|string|max:500',
        ]);

        $medicamento = Medicamento::findOrFail($datos['medicamento_id']);

        if ($medicamento->stock < 1) {
            return back()->withInput()->withErrors(['medicamento_id' => 'No hay stock de '.$medicamento->nombre.'.']);
        }

        $receta = Receta::create($datos + [
            'codigo' => Receta::siguienteCodigo(),
            'consulta_id' => $consulta->id,
        ]);

        $medicamento->decrement('stock');

        return redirect()->route('veterinario.consultas.show', $consulta)
            ->with('success', 'Receta '.$receta->codigo.' emitida correctamente.');
    }

    public function imprimir(Request $request, Receta $receta)
    {
        $this->verificarConsulta($request, $receta->consulta);

        $receta->load(['consulta.mascota.propietario', 'consulta.veterinario', 'medicamento']);

        return view('recetas.imprimir', compact('receta'));
    }

    private function verificarConsulta(Request $request, Consulta $consulta): void
    {
        abort_unless($consulta->veterinario_id === $request->user()->id, 403, 'Esta consulta no es tuya.');
    }
}
