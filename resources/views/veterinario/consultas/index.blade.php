@extends('layouts.plantilla')

@section('titulo', 'Consultas')

@section('contenido')
    <h1>Consultas atendidas</h1>

    @if ($consultas->isEmpty())
        <div class="tarjeta vacio">
            <p>Todavía no has registrado consultas. Atiende una cita desde tu agenda.</p>
            <a href="{{ route('veterinario.agenda.index') }}" class="btn btn-acento">Ir a la agenda</a>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Mascota</th>
                    <th>Propietario</th>
                    <th>Diagnóstico</th>
                    <th>Recetas</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consultas as $consulta)
                    <tr>
                        <td>{{ $consulta->created_at->format('d/m/Y') }}</td>
                        <td>{{ $consulta->mascota->nombre }}</td>
                        <td>{{ $consulta->mascota->propietario->name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($consulta->diagnostico, 60) }}</td>
                        <td><span class="badge">{{ $consulta->recetas_count }}</span></td>
                        <td><a href="{{ route('veterinario.consultas.show', $consulta) }}">Ver</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
