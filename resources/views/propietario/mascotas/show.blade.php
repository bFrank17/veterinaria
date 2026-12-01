@extends('layouts.plantilla')

@section('titulo', $mascota->nombre)

@section('contenido')
    <div class="cabecera-pagina">
        <h1>{{ $mascota->nombre }}</h1>
        <div>
            <a href="{{ route('propietario.mascotas.edit', $mascota) }}" class="btn btn-secundario">Editar datos</a>
            <a href="{{ route('propietario.citas.create', ['mascota' => $mascota->id]) }}" class="btn btn-primario">Solicitar cita</a>
        </div>
    </div>

    <div class="tarjeta">
        <h2>Datos de la mascota</h2>
        <div class="detalle">
            <div><span>Especie</span>{{ $mascota->especie }}</div>
            <div><span>Raza</span>{{ $mascota->raza ?? '—' }}</div>
            <div><span>Sexo</span>{{ ucfirst($mascota->sexo) }}</div>
            <div><span>Fecha de nacimiento</span>{{ $mascota->fecha_nacimiento->format('d/m/Y') }}</div>
            <div><span>Edad</span>{{ $mascota->edad() }}</div>
            <div><span>Peso</span>{{ $mascota->peso ? $mascota->peso.' kg' : '—' }}</div>
        </div>
    </div>

    <h2>Historial de citas</h2>
    @if ($mascota->citas->isEmpty())
        <div class="tarjeta vacio">
            <p>{{ $mascota->nombre }} todavía no tiene citas.</p>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Tipo</th>
                    <th>Motivo</th>
                    <th>Veterinario</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mascota->citas as $cita)
                    <tr>
                        <td>{{ $cita->fecha->format('d/m/Y') }}</td>
                        <td>{{ $cita->horaCorta() }}</td>
                        <td>{{ $cita->tipo }}</td>
                        <td>{{ $cita->motivo }}</td>
                        <td>{{ $cita->veterinario->name }}</td>
                        <td><span class="estado estado-{{ $cita->estado }}">{{ ucfirst($cita->estado) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Vacunas y desparasitaciones</h2>
    @if ($mascota->vacunaciones->isEmpty())
        <div class="tarjeta vacio">
            <p>No hay vacunas ni desparasitaciones registradas.</p>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Aplicada</th>
                    <th>Tipo</th>
                    <th>Producto</th>
                    <th>Próxima dosis</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mascota->vacunaciones as $vacunacion)
                    <tr>
                        <td>{{ $vacunacion->fecha_aplicacion->format('d/m/Y') }}</td>
                        <td>{{ $vacunacion->nombreTipo() }}</td>
                        <td>{{ $vacunacion->producto }}</td>
                        <td>{{ $vacunacion->proxima_dosis?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Historial clínico</h2>
    @if ($mascota->consultas->isEmpty())
        <div class="tarjeta vacio">
            <p>Todavía no hay consultas registradas.</p>
        </div>
    @else
        @foreach ($mascota->consultas as $consulta)
            <div class="tarjeta">
                <strong>{{ $consulta->created_at->format('d/m/Y') }}</strong> · {{ $consulta->veterinario->name }}
                <p><b>Diagnóstico:</b> {{ $consulta->diagnostico }}</p>
                @if ($consulta->tratamiento)
                    <p><b>Tratamiento:</b> {{ $consulta->tratamiento }}</p>
                @endif
                @foreach ($consulta->recetas as $receta)
                    <p class="receta">Receta {{ $receta->codigo }}: {{ $receta->medicamento->nombreCompleto() }}, {{ $receta->dosis }} {{ strtolower($receta->frecuencia) }} por {{ $receta->duracion_dias }} días.
                        <a href="{{ route('propietario.recetas.imprimir', $receta) }}">Ver receta</a></p>
                @endforeach
            </div>
        @endforeach
    @endif

    <p><a href="{{ route('propietario.mascotas.index') }}">← Volver a mis mascotas</a></p>
@endsection
