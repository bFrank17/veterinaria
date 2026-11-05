@extends('layouts.plantilla')

@section('titulo', 'Agenda')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Agenda del día</h1>
        <a href="{{ route('veterinario.consultas.create') }}" class="btn btn-primario">Registrar consulta</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Hora</th>
                <th>Mascota</th>
                <th>Especie</th>
                <th>Propietario</th>
                <th>Tipo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($citas as $cita)
                <tr>
                    <td>{{ $cita['hora'] }}</td>
                    <td>{{ $cita['mascota'] }}</td>
                    <td>{{ $cita['especie'] }}</td>
                    <td>{{ $cita['propietario'] }}</td>
                    <td>{{ $cita['tipo'] }}</td>
                    <td><span class="badge">{{ $cita['estado'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
