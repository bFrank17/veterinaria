@extends('layouts.plantilla')

@section('titulo', 'Registrar mascota')

@section('contenido')
    <h1>Registrar mascota</h1>

    <form method="POST" action="{{ route('propietario.mascotas.store') }}" class="tarjeta formulario">
        @csrf

        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}">
            @error('nombre') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="fila">
            <div class="campo">
                <label for="especie">Especie</label>
                <select id="especie" name="especie">
                    <option value="">-- Seleccione --</option>
                    @foreach ($especies as $especie)
                        <option value="{{ $especie }}" @selected(old('especie') == $especie)>{{ $especie }}</option>
                    @endforeach
                </select>
                @error('especie') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="raza">Raza</label>
                <input type="text" id="raza" name="raza" value="{{ old('raza') }}">
                @error('raza') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label for="sexo">Sexo</label>
                <select id="sexo" name="sexo">
                    <option value="">-- Seleccione --</option>
                    <option value="macho" @selected(old('sexo') == 'macho')>Macho</option>
                    <option value="hembra" @selected(old('sexo') == 'hembra')>Hembra</option>
                </select>
                @error('sexo') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
                @error('fecha_nacimiento') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="peso">Peso (kg)</label>
            <input type="number" step="0.1" id="peso" name="peso" value="{{ old('peso') }}">
            @error('peso') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('propietario.mascotas.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
