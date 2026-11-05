@extends('layouts.plantilla')

@section('titulo', 'Registrar consulta')

@section('contenido')
    <h1>Registrar consulta</h1>

    <form method="POST" action="{{ route('veterinario.consultas.store') }}" class="tarjeta formulario">
        @csrf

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

        <div class="fila">
            <div class="campo">
                <label for="peso">Peso (kg)</label>
                <input type="number" step="0.1" id="peso" name="peso" value="{{ old('peso') }}">
                @error('peso') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="temperatura">Temperatura (°C)</label>
                <input type="number" step="0.1" id="temperatura" name="temperatura" value="{{ old('temperatura') }}">
                @error('temperatura') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="sintomas">Síntomas</label>
            <textarea id="sintomas" name="sintomas" rows="3">{{ old('sintomas') }}</textarea>
            @error('sintomas') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="diagnostico">Diagnóstico</label>
            <textarea id="diagnostico" name="diagnostico" rows="3">{{ old('diagnostico') }}</textarea>
            @error('diagnostico') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Guardar consulta</button>
        <a href="{{ route('veterinario.agenda.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
