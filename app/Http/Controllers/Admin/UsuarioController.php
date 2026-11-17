<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private const ROLES = ['administrador' => 'Administrador', 'veterinario' => 'Veterinario', 'propietario' => 'Propietario'];

    /**
     * Lista los usuarios, con filtro opcional por rol.
     */
    public function index(Request $request)
    {
        $rol = $request->query('rol');

        if (! array_key_exists($rol, self::ROLES)) {
            $rol = null;
        }

        $usuarios = User::when($rol, fn ($q) => $q->where('rol', $rol))
            ->orderBy('name')
            ->get();

        return view('admin.usuarios.index', ['usuarios' => $usuarios, 'roles' => self::ROLES, 'rol' => $rol]);
    }

    public function create()
    {
        return view('admin.usuarios.create', ['roles' => self::ROLES]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'rol' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $usuario = User::create($datos);
        $usuario->markEmailAsVerified();

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario '.$usuario->name.' registrado correctamente.');
    }

    public function edit(User $usuario)
    {
        return view('admin.usuarios.edit', ['usuario' => $usuario, 'roles' => self::ROLES]);
    }

    /**
     * Actualiza los datos. La contraseña solo cambia si se escribe una nueva.
     */
    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            'rol' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($usuario->id === $request->user()->id && $datos['rol'] !== 'administrador') {
            return back()->withInput()->withErrors(['rol' => 'No puedes quitarte el rol de administrador.']);
        }

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Datos de '.$usuario->name.' actualizados.');
    }

    public function destroy(Request $request, User $usuario)
    {
        if ($usuario->id === $request->user()->id) {
            return back()->withErrors(['usuario' => 'No puedes eliminar tu propia cuenta.']);
        }

        if ($usuario->esVeterinario() && $usuario->citasAsignadas()->exists()) {
            return back()->withErrors(['usuario' => 'No se puede eliminar a '.$usuario->name.' porque tiene citas asignadas.']);
        }

        $usuario->delete();

        return back()->with('success', 'Usuario eliminado.');
    }
}
