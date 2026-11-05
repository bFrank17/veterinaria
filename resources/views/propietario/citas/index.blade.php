@extends('layouts.plantilla')

@section('titulo', 'Mis citas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Mis citas</h1>
        <a href="{{ route('propietario.citas.create') }}" class="btn btn-primario">+ Solicitar cita</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Mascota</th>
                <th>Tipo</th>
                <th>Veterinario</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($citas as $cita)
                <tr>
                    <td>{{ $cita['fecha'] }}</td>
                    <td>{{ $cita['hora'] }}</td>
                    <td>{{ $cita['mascota'] }}</td>
                    <td>{{ $cita['tipo'] }}</td>
                    <td>{{ $cita['veterinario'] }}</td>
                    <td><span class="badge">{{ $cita['estado'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
