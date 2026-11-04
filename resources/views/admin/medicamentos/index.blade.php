@extends('layouts.plantilla')

@section('titulo', 'Medicamentos')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Catálogo de medicamentos</h1>
        <a href="{{ route('admin.medicamentos.create') }}" class="btn btn-primario">+ Nuevo medicamento</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Presentación</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento['id'] }}</td>
                    <td>{{ $medicamento['nombre'] }}</td>
                    <td>{{ $medicamento['presentacion'] }}</td>
                    <td>{{ $medicamento['stock'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
