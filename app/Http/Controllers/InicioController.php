<?php

namespace App\Http\Controllers;

class InicioController extends Controller
{
    /**
     * Página de bienvenida (visible para invitados y usuarios autenticados).
     */
    public function index()
    {
        $servicios = [
            ['titulo' => 'Consultas', 'descripcion' => 'Atención médica general y controles para tu mascota.'],
            ['titulo' => 'Vacunación', 'descripcion' => 'Calendario de vacunas y desparasitación con recordatorios.'],
            ['titulo' => 'Cirugías', 'descripcion' => 'Programación de cirugías con seguimiento postoperatorio.'],
            ['titulo' => 'Historial clínico', 'descripcion' => 'Toda la información de tu mascota en un solo lugar.'],
        ];

        return view('welcome', compact('servicios'));
    }
}
