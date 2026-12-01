@extends('layouts.plantilla')

@section('titulo', 'Recetas')

@section('contenido')
    <h1>Recetas emitidas</h1>

    @if ($recetas->isEmpty())
        <div class="tarjeta vacio">
            <p>Aún no has emitido recetas. Se emiten desde el detalle de una consulta.</p>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Mascota</th>
                    <th>Medicamento</th>
                    <th>Indicación</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recetas as $receta)
                    <tr>
                        <td>{{ $receta->codigo }}</td>
                        <td>{{ $receta->created_at->format('d/m/Y') }}</td>
                        <td>{{ $receta->consulta->mascota->nombre }}</td>
                        <td>{{ $receta->medicamento->nombreCompleto() }}</td>
                        <td>{{ $receta->dosis }}, {{ $receta->frecuencia }} por {{ $receta->duracion_dias }} días</td>
                        <td class="acciones">
                            <a href="{{ route('veterinario.consultas.show', $receta->consulta) }}">Ver consulta</a>
                            <a href="{{ route('veterinario.recetas.imprimir', $receta) }}">Imprimir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
