@extends('layouts.plantilla')

@section('titulo', 'Medicamentos')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Catálogo de medicamentos</h1>
        <a href="{{ route('admin.medicamentos.create') }}" class="btn btn-primario">+ Nuevo medicamento</a>
    </div>

    @include('partials.errores')

    <form method="GET" action="{{ route('admin.medicamentos.index') }}" class="filtro-fecha">
        <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre">
        <button type="submit" class="btn btn-secundario btn-pequeno">Buscar</button>
        @if ($buscar)
            <a href="{{ route('admin.medicamentos.index') }}">Limpiar</a>
        @endif
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Presentación</th>
                <th>Stock</th>
                <th>Usado en recetas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento->nombre }}</td>
                    <td>{{ $medicamento->presentacion }}</td>
                    <td>
                        {{ $medicamento->stock }}
                        @if ($medicamento->stock < 10)
                            <span class="estado estado-pendiente">Stock bajo</span>
                        @endif
                    </td>
                    <td>{{ $medicamento->recetas_count }}</td>
                    <td class="acciones">
                        <a href="{{ route('admin.medicamentos.edit', $medicamento) }}">Editar</a>
                        <form method="POST" action="{{ route('admin.medicamentos.destroy', $medicamento) }}" onsubmit="return confirm('¿Eliminar {{ $medicamento->nombre }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-peligro btn-pequeno">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se encontraron medicamentos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
