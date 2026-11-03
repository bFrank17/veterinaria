<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Página principal del usuario autenticado.
     * Los datos son de ejemplo (arreglos estáticos): en este hito no se consulta la BD.
     */
    public function index(Request $request)
    {
        $rol = $request->user()->rol;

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
                ['etiqueta' => 'Mis mascotas', 'valor' => 2],
                ['etiqueta' => 'Citas pendientes', 'valor' => 1],
                ['etiqueta' => 'Próxima vacuna', 'valor' => '12/11/2026'],
            ],
        };

        return view('dashboard', compact('rol', 'resumen'));
    }
}
