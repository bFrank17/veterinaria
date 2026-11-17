@extends('layouts.plantilla')

@section('titulo', 'Atender cita')

@section('contenido')
    <h1>Atender a {{ $cita->mascota->nombre }}</h1>

    <div class="tarjeta">
        <div class="detalle">
            <div><span>Propietario</span>{{ $cita->mascota->propietario->name }}</div>
            <div><span>Especie / raza</span>{{ $cita->mascota->especie }} · {{ $cita->mascota->raza ?? '—' }}</div>
            <div><span>Edad</span>{{ $cita->mascota->edad() }}</div>
            <div><span>Cita</span>{{ $cita->tipo }} · {{ $cita->fecha->format('d/m/Y') }} {{ $cita->horaCorta() }}</div>
            <div><span>Motivo</span>{{ $cita->motivo }}</div>
        </div>
    </div>

    <h2>Historial clínico</h2>
    @if ($historial->isEmpty())
        <p>Es la primera consulta registrada de {{ $cita->mascota->nombre }}.</p>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Diagnóstico</th>
                    <th>Tratamiento</th>
                    <th>Peso</th>
                    <th>Veterinario</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($historial as $anterior)
                    <tr>
                        <td>{{ $anterior->created_at->format('d/m/Y') }}</td>
                        <td>{{ $anterior->diagnostico }}</td>
                        <td>{{ $anterior->tratamiento ?? '—' }}</td>
                        <td>{{ $anterior->peso }} kg</td>
                        <td>{{ $anterior->veterinario->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Registrar consulta</h2>
    @include('partials.errores')

    <form method="POST" action="{{ route('veterinario.consultas.store', $cita) }}" class="tarjeta formulario">
        @csrf

        <div class="fila">
            <div class="campo">
                <label for="peso">Peso (kg) *</label>
                <input type="number" step="0.1" id="peso" name="peso" value="{{ old('peso', $cita->mascota->peso) }}">
                @error('peso') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="temperatura">Temperatura (°C) *</label>
                <input type="number" step="0.1" id="temperatura" name="temperatura" value="{{ old('temperatura') }}">
                @error('temperatura') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="sintomas">Síntomas *</label>
            <textarea id="sintomas" name="sintomas" rows="3">{{ old('sintomas') }}</textarea>
            @error('sintomas') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="diagnostico">Diagnóstico *</label>
            <textarea id="diagnostico" name="diagnostico" rows="3">{{ old('diagnostico') }}</textarea>
            @error('diagnostico') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="tratamiento">Tratamiento administrado</label>
            <textarea id="tratamiento" name="tratamiento" rows="2">{{ old('tratamiento') }}</textarea>
            @error('tratamiento') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo campo-check">
            <label>
                <input type="checkbox" name="emitir_receta" value="1" @checked(old('emitir_receta'))>
                Emitir receta después de guardar
            </label>
        </div>

        <button type="submit" class="btn btn-primario">Guardar consulta</button>
        <a href="{{ route('veterinario.agenda.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
