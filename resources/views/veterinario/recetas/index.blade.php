@extends('layouts.plantilla')

@section('titulo', 'Recetas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Recetas emitidas</h1>
        <a href="{{ route('veterinario.recetas.create') }}" class="btn btn-primario">+ Emitir receta</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Código</th>
                <th>Fecha</th>
                <th>Mascota</th>
                <th>Medicamento</th>
                <th>Indicaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recetas as $receta)
                <tr>
                    <td>{{ $receta['codigo'] }}</td>
                    <td>{{ $receta['fecha'] }}</td>
                    <td>{{ $receta['mascota'] }}</td>
                    <td>{{ $receta['medicamento'] }}</td>
                    <td>{{ $receta['indicaciones'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
