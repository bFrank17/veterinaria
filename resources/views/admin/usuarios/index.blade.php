@extends('layouts.plantilla')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Usuarios del sistema</h1>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primario">+ Nuevo usuario</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario['id'] }}</td>
                    <td>{{ $usuario['nombre'] }}</td>
                    <td>{{ $usuario['email'] }}</td>
                    <td><span class="badge">{{ $usuario['rol'] }}</span></td>
                    <td>{{ $usuario['estado'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
