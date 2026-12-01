<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Medicamento;
use App\Models\User;
use App\Models\Vacunacion;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * Resumen de la actividad de la clínica entre dos fechas (por defecto, el mes actual).
     */
    public function index(Request $request)
    {
        $datos = $request->validate([
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date|after_or_equal:desde',
        ]);

        $desde = $datos['desde'] ?? now()->startOfMonth()->format('Y-m-d');
        $hasta = $datos['hasta'] ?? now()->endOfMonth()->format('Y-m-d');

        $citasPorEstado = Cita::whereBetween('fecha', [$desde, $hasta])
            ->selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $veterinarios = User::veterinarios()
            ->withCount([
                'citasAsignadas as citas' => fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]),
                'citasAsignadas as atendidas' => fn ($q) => $q->whereBetween('fecha', [$desde, $hasta])->where('estado', 'atendida'),
            ])
            ->get();

        $medicamentos = Medicamento::withCount([
            'recetas' => fn ($q) => $q->whereBetween('created_at', [$desde.' 00:00:00', $hasta.' 23:59:59']),
        ])
            ->orderByDesc('recetas_count')
            ->take(5)
            ->get();

        $vacunasAplicadas = Vacunacion::whereBetween('fecha_aplicacion', [$desde, $hasta])->count();

        return view('admin.reportes.index', compact('desde', 'hasta', 'citasPorEstado', 'veterinarios', 'medicamentos', 'vacunasAplicadas'));
    }
}
