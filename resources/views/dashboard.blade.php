@extends('layouts.plantilla')

@section('titulo', 'Dashboard')

@section('contenido')
    <h1>Dashboard</h1>
    <p>Bienvenido(a), {{ Auth::user()->name }}. Este es tu panel como <strong>{{ $rol }}</strong>.</p>

    <div class="grid">
        @foreach ($resumen as $item)
            <div class="tarjeta indicador">
                <div>{{ $item['etiqueta'] }}</div>
                <div class="valor">{{ $item['valor'] }}</div>
            </div>
        @endforeach
    </div>

    @if ($rol === 'propietario')
        <div class="tarjeta indicador">
            <h2>Próxima cita</h2>
            @if ($proximaCita)
                <p>
                    <strong>{{ $proximaCita->mascota->nombre }}</strong> ·
                    {{ $proximaCita->tipo }} ·
                    {{ $proximaCita->fecha->format('d/m/Y') }} a las {{ $proximaCita->horaCorta() }}
                    <span class="estado estado-{{ $proximaCita->estado }}">{{ ucfirst($proximaCita->estado) }}</span>
                </p>
            @else
                <p>No tienes citas próximas.</p>
            @endif

            <h2>Próxima vacuna o desparasitación</h2>
            @if ($proximaVacuna)
                <p>
                    <strong>{{ $proximaVacuna->mascota->nombre }}</strong> ·
                    {{ $proximaVacuna->nombreTipo() }} ({{ $proximaVacuna->producto }}) ·
                    {{ $proximaVacuna->proxima_dosis->format('d/m/Y') }}
                </p>
            @else
                <p>No hay dosis programadas.</p>
            @endif
        </div>
    @endif

    <div class="tarjeta">
        <h2>Accesos rápidos</h2>

        @if ($rol === 'administrador')
            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primario">Registrar usuario</a>
            <a href="{{ route('admin.medicamentos.create') }}" class="btn btn-secundario">Registrar medicamento</a>
            <a href="{{ route('admin.medicamentos.index') }}" class="btn btn-acento">Revisar stock</a>
        @elseif ($rol === 'veterinario')
            <a href="{{ route('veterinario.agenda.index', ['fecha' => date('Y-m-d')]) }}" class="btn btn-primario">Ver agenda de hoy</a>
            <a href="{{ route('veterinario.consultas.index') }}" class="btn btn-secundario">Consultas atendidas</a>
            <a href="{{ route('veterinario.recetas.index') }}" class="btn btn-acento">Recetas emitidas</a>
        @else
            <a href="{{ route('propietario.citas.create') }}" class="btn btn-primario">Solicitar cita</a>
            <a href="{{ route('propietario.mascotas.create') }}" class="btn btn-secundario">Registrar mascota</a>
        @endif
    </div>
@endsection
