@extends('layouts.plantilla')

@section('titulo', 'Mis mascotas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Mis mascotas</h1>
        <a href="{{ route('propietario.mascotas.create') }}" class="btn btn-primario">+ Registrar mascota</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Sexo</th>
                <th>Edad</th>
                <th>Próxima vacuna</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mascotas as $mascota)
                <tr>
                    <td>{{ $mascota['nombre'] }}</td>
                    <td>{{ $mascota['especie'] }}</td>
                    <td>{{ $mascota['raza'] }}</td>
                    <td>{{ $mascota['sexo'] }}</td>
                    <td>{{ $mascota['edad'] }}</td>
                    <td><span class="badge">{{ $mascota['proxima_vacuna'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
