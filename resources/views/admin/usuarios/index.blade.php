@extends('layouts.plantilla')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Usuarios del sistema</h1>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primario">+ Nuevo usuario</a>
    </div>

    @include('partials.errores')

    <div class="filtros">
        <a href="{{ route('admin.usuarios.index') }}" class="{{ $rol ? '' : 'activo' }}">Todos</a>
        @foreach ($roles as $valor => $texto)
            <a href="{{ route('admin.usuarios.index', ['rol' => $valor]) }}" class="{{ $rol === $valor ? 'activo' : '' }}">{{ $texto }}</a>
        @endforeach
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Registrado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td><span class="badge">{{ ucfirst($usuario->rol) }}</span></td>
                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                    <td class="acciones">
                        <a href="{{ route('admin.usuarios.edit', $usuario) }}">Editar</a>
                        @if ($usuario->id !== Auth::id())
                            <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}" onsubmit="return confirm('¿Eliminar a {{ $usuario->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-peligro btn-pequeno">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay usuarios con ese rol.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
