@extends('layouts.plantilla')

@section('titulo', 'Nuevo medicamento')

@section('contenido')
    <h1>Registrar medicamento</h1>

    <form method="POST" action="{{ route('admin.medicamentos.store') }}" class="tarjeta formulario">
        @csrf

        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}">
            @error('nombre') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="presentacion">Presentación</label>
            <input type="text" id="presentacion" name="presentacion" value="{{ old('presentacion') }}" placeholder="Ej. Tabletas 250 mg">
            @error('presentacion') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0">
            @error('stock') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('admin.medicamentos.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
