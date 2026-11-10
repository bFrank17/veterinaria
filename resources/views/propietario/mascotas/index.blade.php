@extends('layouts.plantilla')

@section('titulo', 'Mis mascotas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Mis mascotas</h1>
        <a href="{{ route('propietario.mascotas.create') }}" class="btn btn-primario">+ Registrar mascota</a>
    </div>

    @if ($mascotas->isEmpty())
        <div class="tarjeta vacio">
            <p>Aún no tienes mascotas registradas.</p>
            <a href="{{ route('propietario.mascotas.create') }}" class="btn btn-acento">Registrar mi primera mascota</a>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Sexo</th>
                    <th>Edad</th>
                    <th>Peso</th>
                    <th>Citas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mascotas as $mascota)
                    <tr>
                        <td><strong>{{ $mascota->nombre }}</strong></td>
                        <td>{{ $mascota->especie }}</td>
                        <td>{{ $mascota->raza ?? '—' }}</td>
                        <td>{{ ucfirst($mascota->sexo) }}</td>
                        <td>{{ $mascota->edad() }}</td>
                        <td>{{ $mascota->peso ? $mascota->peso.' kg' : '—' }}</td>
                        <td><span class="badge">{{ $mascota->citas_count }}</span></td>
                        <td class="acciones">
                            <a href="{{ route('propietario.mascotas.show', $mascota) }}">Ver</a>
                            <a href="{{ route('propietario.mascotas.edit', $mascota) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
