<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Listado de usuarios (datos de ejemplo, sin consultas a la BD).
     */
    public function index()
    {
        $usuarios = [
            ['id' => 1, 'nombre' => 'Administrador VetSystem', 'email' => 'admin@vetsystem.test', 'rol' => 'Administrador', 'estado' => 'Activo'],
            ['id' => 2, 'nombre' => 'Dra. Carla Ramírez', 'email' => 'veterinario@vetsystem.test', 'rol' => 'Veterinario', 'estado' => 'Activo'],
            ['id' => 3, 'nombre' => 'Dr. Luis Mendoza', 'email' => 'lmendoza@vetsystem.test', 'rol' => 'Veterinario', 'estado' => 'Activo'],
            ['id' => 4, 'nombre' => 'Juan Pérez', 'email' => 'propietario@vetsystem.test', 'rol' => 'Propietario', 'estado' => 'Activo'],
            ['id' => 5, 'nombre' => 'María Torres', 'email' => 'mtorres@gmail.com', 'rol' => 'Propietario', 'estado' => 'Inactivo'],
        ];

        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Formulario para registrar un usuario.
     */
    public function create()
    {
        $roles = ['administrador' => 'Administrador', 'veterinario' => 'Veterinario', 'propietario' => 'Propietario'];

        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Valida el formulario. En el Hito 1 todavía no se guarda en la BD.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rol' => 'required|in:administrador,veterinario,propietario',
            'password' => 'required|string|min:8|confirmed',
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Datos válidos. (Hito 1: el usuario aún no se guarda en la base de datos)');
    }
}
