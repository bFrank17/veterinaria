<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    /**
     * El propietario solo puede ver las recetas de sus propias mascotas.
     */
    public function imprimir(Request $request, Receta $receta)
    {
        $receta->load(['consulta.mascota.propietario', 'consulta.veterinario', 'medicamento']);

        abort_unless($receta->consulta->mascota->perteneceA($request->user()), 403, 'Esta receta no te pertenece.');

        return view('recetas.imprimir', compact('receta'));
    }
}
