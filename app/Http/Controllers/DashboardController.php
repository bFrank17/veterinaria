<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Página principal del usuario autenticado.
     * Hito 2: el panel del propietario (cliente) muestra datos reales de la BD.
     * Los paneles de administrador y veterinario siguen con datos de ejemplo.
     */
    public function index(Request $request)
    {
        $usuario = $request->user();
        $rol = $usuario->rol;
        $proximaCita = null;

        $resumen = match ($rol) {
            'administrador' => [
                ['etiqueta' => 'Usuarios registrados', 'valor' => 24],
                ['etiqueta' => 'Veterinarios', 'valor' => 4],
                ['etiqueta' => 'Medicamentos en catálogo', 'valor' => 58],
            ],
            'veterinario' => [
                ['etiqueta' => 'Citas de hoy', 'valor' => 6],
                ['etiqueta' => 'Cirugías programadas', 'valor' => 1],
                ['etiqueta' => 'Recetas emitidas (mes)', 'valor' => 37],
            ],
            default => [
                ['etiqueta' => 'Mis mascotas', 'valor' => $usuario->mascotas()->count()],
                ['etiqueta' => 'Citas pendientes', 'valor' => Cita::delPropietario($usuario->id)->whereIn('estado', ['pendiente', 'confirmada'])->count()],
                ['etiqueta' => 'Citas atendidas', 'valor' => Cita::delPropietario($usuario->id)->where('estado', 'atendida')->count()],
            ],
        };

        if ($rol === 'propietario') {
            $proximaCita = Cita::proximaDelPropietario($usuario->id);
        }

        return view('dashboard', compact('rol', 'resumen', 'proximaCita'));
    }
}
