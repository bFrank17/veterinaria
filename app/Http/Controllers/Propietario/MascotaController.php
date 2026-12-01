<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    /**
     * Listado de las mascotas del propietario autenticado (datos reales de la BD).
     */
    public function index(Request $request)
    {
        $mascotas = Mascota::listarDelPropietario($request->user()->id);

        return view('propietario.mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        $especies = Mascota::ESPECIES;

        return view('propietario.mascotas.create', compact('especies'));
    }

    /**
     * Registra una mascota para el propietario autenticado.
     */
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas());

        $request->user()->mascotas()->create($datos);

        return redirect()->route('propietario.mascotas.index')
            ->with('success', 'Mascota "'.$datos['nombre'].'" registrada correctamente.');
    }

    /**
     * Detalle de la mascota con su historial de citas.
     */
    public function show(Request $request, Mascota $mascota)
    {
        $this->verificarPropietario($request, $mascota);

        $mascota->load([
            'citas' => fn ($q) => $q->with('veterinario')->orderByDesc('fecha'),
            'consultas' => fn ($q) => $q->with(['veterinario', 'recetas.medicamento'])->latest(),
            'vacunaciones' => fn ($q) => $q->latest('fecha_aplicacion'),
        ]);

        return view('propietario.mascotas.show', compact('mascota'));
    }

    public function edit(Request $request, Mascota $mascota)
    {
        $this->verificarPropietario($request, $mascota);

        $especies = Mascota::ESPECIES;

        return view('propietario.mascotas.edit', compact('mascota', 'especies'));
    }

    public function update(Request $request, Mascota $mascota)
    {
        $this->verificarPropietario($request, $mascota);

        $datos = $request->validate($this->reglas());

        $mascota->update($datos);

        return redirect()->route('propietario.mascotas.show', $mascota)
            ->with('success', 'Datos de "'.$mascota->nombre.'" actualizados correctamente.');
    }

    /**
     * Reglas de validación del formulario de mascota.
     */
    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:80',
            'especie' => 'required|in:'.implode(',', Mascota::ESPECIES),
            'raza' => 'nullable|string|max:80',
            'sexo' => 'required|in:macho,hembra',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'peso' => 'nullable|numeric|min:0|max:200',
        ];
    }

    /**
     * Un propietario solo puede ver y editar sus propias mascotas.
     */
    private function verificarPropietario(Request $request, Mascota $mascota): void
    {
        abort_unless($mascota->perteneceA($request->user()), 403, 'Esta mascota no te pertenece.');
    }
}
