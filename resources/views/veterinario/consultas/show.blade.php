@extends('layouts.plantilla')

@section('titulo', 'Consulta')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Consulta de {{ $consulta->mascota->nombre }}</h1>
        <div>
            <a href="{{ route('veterinario.vacunaciones.create', ['mascota' => $consulta->mascota_id]) }}" class="btn btn-secundario">+ Registrar vacuna</a>
            <a href="{{ route('veterinario.recetas.create', $consulta) }}" class="btn btn-primario">+ Emitir receta</a>
        </div>
    </div>

    <div class="tarjeta">
        <div class="detalle">
            <div><span>Fecha</span>{{ $consulta->created_at->format('d/m/Y H:i') }}</div>
            <div><span>Propietario</span>{{ $consulta->mascota->propietario->name }}</div>
            <div><span>Tipo de cita</span>{{ $consulta->cita->tipo }}</div>
            <div><span>Peso</span>{{ $consulta->peso }} kg</div>
            <div><span>Temperatura</span>{{ $consulta->temperatura }} °C</div>
        </div>
        <h3>Síntomas</h3>
        <p>{{ $consulta->sintomas }}</p>
        <h3>Diagnóstico</h3>
        <p>{{ $consulta->diagnostico }}</p>
        <h3>Tratamiento</h3>
        <p>{{ $consulta->tratamiento ?? 'Sin tratamiento registrado.' }}</p>
    </div>

    <h2>Recetas</h2>
    @if ($consulta->recetas->isEmpty())
        <p>No se emitieron recetas en esta consulta.</p>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Medicamento</th>
                    <th>Dosis</th>
                    <th>Frecuencia</th>
                    <th>Duración</th>
                    <th>Indicaciones</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consulta->recetas as $receta)
                    <tr>
                        <td>{{ $receta->codigo }}</td>
                        <td>{{ $receta->medicamento->nombreCompleto() }}</td>
                        <td>{{ $receta->dosis }}</td>
                        <td>{{ $receta->frecuencia }}</td>
                        <td>{{ $receta->duracion_dias }} días</td>
                        <td>{{ $receta->indicaciones ?? '—' }}</td>
                        <td><a href="{{ route('veterinario.recetas.imprimir', $receta) }}">Imprimir</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a href="{{ route('veterinario.consultas.index') }}">← Volver a consultas</a></p>
@endsection
