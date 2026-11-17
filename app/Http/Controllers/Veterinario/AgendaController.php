<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    /**
     * Muestra las citas del veterinario. Sin fecha muestra todas las próximas.
     */
    public function index(Request $request)
    {
        $fecha = $request->query('fecha');

        if ($fecha && ! strtotime($fecha)) {
            $fecha = null;
        }

        $citas = Cita::agendaDelVeterinario($request->user()->id, $fecha);

        return view('veterinario.agenda.index', compact('citas', 'fecha'));
    }

    public function confirmar(Request $request, Cita $cita)
    {
        abort_unless($cita->veterinario_id === $request->user()->id, 403, 'Esta cita no está asignada a ti.');

        if ($cita->estado !== 'pendiente') {
            return back()->withErrors(['cita' => 'Solo se pueden confirmar citas pendientes.']);
        }

        $cita->update(['estado' => 'confirmada']);

        return back()->with('success', 'Cita de '.$cita->mascota->nombre.' confirmada.');
    }
}
