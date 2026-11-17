<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $consultas = Consulta::listarDelVeterinario($request->user()->id);

        return view('veterinario.consultas.index', compact('consultas'));
    }

    /**
     * Formulario para atender una cita, junto con el historial de la mascota.
     */
    public function create(Request $request, Cita $cita)
    {
        $this->verificarCita($request, $cita);

        if (! $cita->sePuedeAtender()) {
            return redirect()->route('veterinario.agenda.index')
                ->withErrors(['cita' => 'Esta cita ya fue atendida o está cancelada.']);
        }

        $cita->load('mascota.propietario');
        $historial = $cita->mascota->consultas()->with('veterinario')->latest()->get();

        return view('veterinario.consultas.create', compact('cita', 'historial'));
    }

    /**
     * Guarda la consulta y marca la cita como atendida.
     */
    public function store(Request $request, Cita $cita)
    {
        $this->verificarCita($request, $cita);

        if (! $cita->sePuedeAtender()) {
            return redirect()->route('veterinario.agenda.index')
                ->withErrors(['cita' => 'Esta cita ya fue atendida o está cancelada.']);
        }

        $datos = $request->validate([
            'sintomas' => 'required|string|max:1000',
            'diagnostico' => 'required|string|max:1000',
            'tratamiento' => 'nullable|string|max:1000',
            'peso' => 'required|numeric|min:0.1|max:200',
            'temperatura' => 'required|numeric|between:30,45',
        ]);

        $consulta = DB::transaction(function () use ($cita, $datos, $request) {
            $cita->update(['estado' => 'atendida']);

            return Consulta::create($datos + [
                'cita_id' => $cita->id,
                'mascota_id' => $cita->mascota_id,
                'veterinario_id' => $request->user()->id,
            ]);
        });

        $cita->mascota->update(['peso' => $datos['peso']]);

        if ($request->boolean('emitir_receta')) {
            return redirect()->route('veterinario.recetas.create', $consulta)
                ->with('success', 'Consulta registrada. Ahora emite la receta.');
        }

        return redirect()->route('veterinario.consultas.show', $consulta)
            ->with('success', 'Consulta de '.$cita->mascota->nombre.' registrada correctamente.');
    }

    public function show(Request $request, Consulta $consulta)
    {
        abort_unless($consulta->veterinario_id === $request->user()->id, 403, 'Esta consulta no es tuya.');

        $consulta->load(['mascota.propietario', 'cita', 'recetas.medicamento']);

        return view('veterinario.consultas.show', compact('consulta'));
    }

    private function verificarCita(Request $request, Cita $cita): void
    {
        abort_unless($cita->veterinario_id === $request->user()->id, 403, 'Esta cita no está asignada a ti.');
    }
}
