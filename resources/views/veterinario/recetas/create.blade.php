@extends('layouts.plantilla')

@section('titulo', 'Emitir receta')

@section('contenido')
    <h1>Emitir receta digital</h1>

    <form method="POST" action="{{ route('veterinario.recetas.store') }}" class="tarjeta formulario">
        @csrf

        <div class="fila">
            <div class="campo">
                <label for="mascota">Paciente</label>
                <select id="mascota" name="mascota">
                    <option value="">-- Seleccione --</option>
                    @foreach ($mascotas as $mascota)
                        <option value="{{ $mascota }}" @selected(old('mascota') == $mascota)>{{ $mascota }}</option>
                    @endforeach
                </select>
                @error('mascota') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="medicamento">Medicamento</label>
                <select id="medicamento" name="medicamento">
                    <option value="">-- Seleccione --</option>
                    @foreach ($medicamentos as $medicamento)
                        <option value="{{ $medicamento }}" @selected(old('medicamento') == $medicamento)>{{ $medicamento }}</option>
                    @endforeach
                </select>
                @error('medicamento') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label for="dosis">Dosis</label>
                <input type="text" id="dosis" name="dosis" value="{{ old('dosis') }}" placeholder="Ej. 1 tableta">
                @error('dosis') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="frecuencia">Frecuencia</label>
                <input type="text" id="frecuencia" name="frecuencia" value="{{ old('frecuencia') }}" placeholder="Ej. cada 12 horas">
                @error('frecuencia') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="duracion">Duración (días)</label>
            <input type="number" id="duracion" name="duracion" value="{{ old('duracion') }}" min="1">
            @error('duracion') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="indicaciones">Indicaciones</label>
            <textarea id="indicaciones" name="indicaciones" rows="3">{{ old('indicaciones') }}</textarea>
            @error('indicaciones') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Emitir receta</button>
        <a href="{{ route('veterinario.recetas.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
