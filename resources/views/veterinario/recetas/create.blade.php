@extends('layouts.plantilla')

@section('titulo', 'Emitir receta')

@section('contenido')
    <h1>Emitir receta para {{ $consulta->mascota->nombre }}</h1>
    <p>Diagnóstico: {{ $consulta->diagnostico }}</p>

    @include('partials.errores')

    <form method="POST" action="{{ route('veterinario.recetas.store', $consulta) }}" class="tarjeta formulario">
        @csrf

        <div class="campo">
            <label for="medicamento_id">Medicamento *</label>
            <select id="medicamento_id" name="medicamento_id">
                <option value="">-- Seleccione --</option>
                @foreach ($medicamentos as $medicamento)
                    <option value="{{ $medicamento->id }}" @selected(old('medicamento_id') == $medicamento->id)>
                        {{ $medicamento->nombreCompleto() }} (stock: {{ $medicamento->stock }})
                    </option>
                @endforeach
            </select>
            @error('medicamento_id') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="fila">
            <div class="campo">
                <label for="dosis">Dosis *</label>
                <input type="text" id="dosis" name="dosis" value="{{ old('dosis') }}" placeholder="Ej. 1 tableta">
                @error('dosis') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="frecuencia">Frecuencia *</label>
                <input type="text" id="frecuencia" name="frecuencia" value="{{ old('frecuencia') }}" placeholder="Ej. cada 12 horas">
                @error('frecuencia') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="duracion_dias">Duración (días) *</label>
            <input type="number" id="duracion_dias" name="duracion_dias" value="{{ old('duracion_dias') }}" min="1">
            @error('duracion_dias') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="indicaciones">Indicaciones</label>
            <textarea id="indicaciones" name="indicaciones" rows="3">{{ old('indicaciones') }}</textarea>
            @error('indicaciones') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Emitir receta</button>
        <a href="{{ route('veterinario.consultas.show', $consulta) }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
