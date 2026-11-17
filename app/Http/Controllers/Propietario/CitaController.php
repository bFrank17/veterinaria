<?php

namespace App\Http\Controllers\Propietario;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Citas del propietario autenticado, con filtro opcional por estado.
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado');
        $estados = ['pendiente', 'confirmada', 'atendida', 'cancelada'];

        if (! in_array($estado, $estados)) {
            $estado = null;
        }

        $citas = Cita::listarDelPropietario($request->user()->id, $estado);

        return view('propietario.citas.index', compact('citas', 'estados', 'estado'));
    }

    public function create(Request $request)
    {
        $mascotas = Mascota::listarDelPropietario($request->user()->id);
        $veterinarios = User::veterinarios()->get();
        $tipos = Cita::TIPOS;

        return view('propietario.citas.create', compact('mascotas', 'veterinarios', 'tipos'));
    }

    /**
     * Registra la solicitud de cita en estado "pendiente".
     */
    public function store(Request $request)
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'mascota_id' => 'required|integer|exists:mascotas,id',
            'veterinario_id' => 'required|integer|exists:users,id',
            'tipo' => 'required|in:'.implode(',', Cita::TIPOS),
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
        ]);

        // La mascota debe ser del propietario autenticado
        $mascota = Mascota::findOrFail($datos['mascota_id']);
        if (! $mascota->perteneceA($usuario)) {
            return back()->withInput()->withErrors(['mascota_id' => 'La mascota seleccionada no es tuya.']);
        }

        // El usuario elegido debe ser veterinario
        if (! User::veterinarios()->whereKey($datos['veterinario_id'])->exists()) {
            return back()->withInput()->withErrors(['veterinario_id' => 'Selecciona un veterinario válido.']);
        }

        if ($datos['fecha'] === today()->format('Y-m-d') && $datos['hora'] <= now()->format('H:i')) {
            return back()->withInput()->withErrors(['hora' => 'Esa hora ya pasó. Elige una hora posterior a la actual.']);
        }

        // El veterinario no debe tener otra cita a la misma hora
        if (Cita::horarioOcupado($datos['veterinario_id'], $datos['fecha'], $datos['hora'])) {
            return back()->withInput()->withErrors(['hora' => 'El veterinario ya tiene una cita en ese horario. Elige otra hora.']);
        }

        $datos['estado'] = 'pendiente';
        Cita::create($datos);

        return redirect()->route('propietario.citas.index')
            ->with('success', 'Cita solicitada para '.$mascota->nombre.' el '.date('d/m/Y', strtotime($datos['fecha'])).' a las '.$datos['hora'].'.');
    }

    /**
     * Cancela una cita pendiente o confirmada del propietario.
     */
    public function cancelar(Request $request, Cita $cita)
    {
        abort_unless($cita->mascota->perteneceA($request->user()), 403, 'Esta cita no te pertenece.');

        if (! $cita->sePuedeCancelar()) {
            return back()->withErrors(['cita' => 'Solo se pueden cancelar citas pendientes o confirmadas.']);
        }

        $cita->update(['estado' => 'cancelada']);

        return back()->with('success', 'La cita del '.$cita->fecha->format('d/m/Y').' fue cancelada.');
    }
}
