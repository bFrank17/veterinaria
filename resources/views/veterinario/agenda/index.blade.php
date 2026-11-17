@extends('layouts.plantilla')

@section('titulo', 'Agenda')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>{{ $fecha ? 'Agenda del '.\Carbon\Carbon::parse($fecha)->format('d/m/Y') : 'Próximas citas' }}</h1>
        <form method="GET" action="{{ route('veterinario.agenda.index') }}" class="filtro-fecha">
            <input type="date" name="fecha" value="{{ $fecha }}">
            <button type="submit" class="btn btn-secundario btn-pequeno">Ver día</button>
            <a href="{{ route('veterinario.agenda.index', ['fecha' => date('Y-m-d')]) }}" class="btn btn-acento btn-pequeno">Hoy</a>
            <a href="{{ route('veterinario.agenda.index') }}" class="btn btn-primario btn-pequeno">Todas</a>
        </form>
    </div>

    @include('partials.errores')

    @if ($citas->isEmpty())
        <div class="tarjeta vacio">
            <p>No tienes citas {{ $fecha ? 'para esta fecha' : 'próximas' }}.</p>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Mascota</th>
                    <th>Propietario</th>
                    <th>Tipo</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($citas as $cita)
                    <tr>
                        <td>{{ $cita->fecha->format('d/m/Y') }}</td>
                        <td>{{ $cita->horaCorta() }}</td>
                        <td><strong>{{ $cita->mascota->nombre }}</strong> ({{ $cita->mascota->especie }})</td>
                        <td>{{ $cita->mascota->propietario->name }}</td>
                        <td>{{ $cita->tipo }}</td>
                        <td>{{ $cita->motivo }}</td>
                        <td><span class="estado estado-{{ $cita->estado }}">{{ ucfirst($cita->estado) }}</span></td>
                        <td class="acciones">
                            @if ($cita->estado === 'pendiente')
                                <form method="POST" action="{{ route('veterinario.citas.confirmar', $cita) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secundario btn-pequeno">Confirmar</button>
                                </form>
                            @endif
                            @if ($cita->sePuedeAtender())
                                <a href="{{ route('veterinario.consultas.create', $cita) }}" class="btn btn-primario btn-pequeno">Atender</a>
                            @elseif ($cita->consulta)
                                <a href="{{ route('veterinario.consultas.show', $cita->consulta) }}">Ver consulta</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
