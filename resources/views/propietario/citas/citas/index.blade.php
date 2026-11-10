@extends('layouts.plantilla')

@section('titulo', 'Mis citas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Mis citas</h1>
        <a href="{{ route('propietario.citas.create') }}" class="btn btn-primario">+ Solicitar cita</a>
    </div>

    @include('partials.errores')

    {{-- Filtro por estado --}}
    <div class="filtros">
        <a href="{{ route('propietario.citas.index') }}" class="{{ $estado ? '' : 'activo' }}">Todas</a>
        @foreach ($estados as $opcion)
            <a href="{{ route('propietario.citas.index', ['estado' => $opcion]) }}" class="{{ $estado === $opcion ? 'activo' : '' }}">{{ ucfirst($opcion) }}</a>
        @endforeach
    </div>

    @if ($citas->isEmpty())
        <div class="tarjeta vacio">
            <p>No hay citas {{ $estado ? 'con estado "'.$estado.'"' : 'registradas' }}.</p>
            <a href="{{ route('propietario.citas.create') }}" class="btn btn-acento">Solicitar una cita</a>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Mascota</th>
                    <th>Tipo</th>
                    <th>Veterinario</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($citas as $cita)
                    <tr>
                        <td>{{ $cita->fecha->format('d/m/Y') }}</td>
                        <td>{{ $cita->horaCorta() }}</td>
                        <td>{{ $cita->mascota->nombre }}</td>
                        <td>{{ $cita->tipo }}</td>
                        <td>{{ $cita->veterinario->name }}</td>
                        <td><span class="estado estado-{{ $cita->estado }}">{{ ucfirst($cita->estado) }}</span></td>
                        <td>
                            @if ($cita->sePuedeCancelar())
                                <form method="POST" action="{{ route('propietario.citas.cancelar', $cita) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-peligro btn-pequeno">Cancelar</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
