<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Medicamento;
use App\Models\Receta;
use App\Models\User;
use App\Models\Vacunacion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Panel principal con los indicadores del rol del usuario.
     */
    public function index(Request $request)
    {
        $usuario = $request->user();
        $rol = $usuario->rol;
        $proximaCita = null;
        $proximaVacuna = null;

        $resumen = match ($rol) {
            'administrador' => [
                ['etiqueta' => 'Usuarios registrados', 'valor' => User::count()],
                ['etiqueta' => 'Veterinarios', 'valor' => User::where('rol', 'veterinario')->count()],
                ['etiqueta' => 'Medicamentos con stock bajo', 'valor' => Medicamento::where('stock', '<', 10)->count()],
            ],
            'veterinario' => [
                ['etiqueta' => 'Citas de hoy', 'valor' => $usuario->citasAsignadas()->whereDate('fecha', today())->where('estado', '!=', 'cancelada')->count()],
                ['etiqueta' => 'Consultas atendidas', 'valor' => Consulta::where('veterinario_id', $usuario->id)->count()],
                ['etiqueta' => 'Recetas emitidas', 'valor' => Receta::whereHas('consulta', fn ($q) => $q->where('veterinario_id', $usuario->id))->count()],
            ],
            default => [
                ['etiqueta' => 'Mis mascotas', 'valor' => $usuario->mascotas()->count()],
                ['etiqueta' => 'Citas pendientes', 'valor' => Cita::delPropietario($usuario->id)->whereIn('estado', ['pendiente', 'confirmada'])->count()],
                ['etiqueta' => 'Citas atendidas', 'valor' => Cita::delPropietario($usuario->id)->where('estado', 'atendida')->count()],
            ],
        };

        if ($rol === 'propietario') {
            $proximaCita = Cita::proximaDelPropietario($usuario->id);
            $proximaVacuna = Vacunacion::whereHas('mascota', fn ($q) => $q->where('user_id', $usuario->id))
                ->with('mascota')
                ->whereDate('proxima_dosis', '>=', today())
                ->orderBy('proxima_dosis')
                ->first();
        }

        return view('dashboard', compact('rol', 'resumen', 'proximaCita', 'proximaVacuna'));
    }
}
