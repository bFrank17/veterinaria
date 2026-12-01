<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\Vacunacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacunacionController extends Controller
{
    public function index(Request $request)
    {
        $vacunaciones = Vacunacion::where('veterinario_id', $request->user()->id)
            ->with('mascota.propietario')
            ->latest('fecha_aplicacion')
            ->get();

        return view('veterinario.vacunaciones.index', compact('vacunaciones'));
    }

    public function create(Request $request)
    {
        $mascotas = Mascota::with('propietario')->orderBy('nombre')->get();
        $tipos = Vacunacion::TIPOS;
        $mascotaElegida = $request->query('mascota');

        return view('veterinario.vacunaciones.create', compact('mascotas', 'tipos', 'mascotaElegida'));
    }

    /**
     * Registra la vacuna o desparasitación aplicada y la fecha de la próxima dosis.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'mascota_id' => 'required|integer|exists:mascotas,id',
            'tipo' => ['required', Rule::in(array_keys(Vacunacion::TIPOS))],
            'producto' => 'required|string|max:120',
            'fecha_aplicacion' => 'required|date|before_or_equal:today',
            'proxima_dosis' => 'nullable|date|after:fecha_aplicacion',
            'observaciones' => 'nullable|string|max:255',
        ]);

        $vacunacion = Vacunacion::create($datos + ['veterinario_id' => $request->user()->id]);

        return redirect()->route('veterinario.vacunaciones.index')
            ->with('success', $vacunacion->nombreTipo().' de '.$vacunacion->mascota->nombre.' registrada correctamente.');
    }
}
