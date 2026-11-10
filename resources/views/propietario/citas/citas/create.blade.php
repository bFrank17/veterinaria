@extends('layouts.plantilla')

@section('titulo', 'Solicitar cita')

@section('contenido')
    <h1>Solicitar cita</h1>

    @if ($mascotas->isEmpty())
        <div class="tarjeta vacio">
            <p>Para solicitar una cita primero debes registrar una mascota.</p>
            <a href="{{ route('propietario.mascotas.create') }}" class="btn btn-acento">Registrar mascota</a>
        </div>
    @else
        @include('partials.errores')

        <form method="POST" action="{{ route('propietario.citas.store') }}" class="tarjeta formulario">
            @csrf

            <div class="fila">
                <div class="campo">
                    <label for="mascota_id">Mascota *</label>
                    <select id="mascota_id" name="mascota_id">
                        <option value="">-- Seleccione --</option>
                        @foreach ($mascotas as $mascota)
                            <option value="{{ $mascota->id }}" @selected(old('mascota_id', request('mascota')) == $mascota->id)>{{ $mascota->nombre }} ({{ $mascota->especie }})</option>
                        @endforeach
                    </select>
                    @error('mascota_id') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="tipo">Tipo de cita *</label>
                    <select id="tipo" name="tipo">
                        <option value="">-- Seleccione --</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo }}" @selected(old('tipo') == $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                    @error('tipo') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="campo">
                <label for="veterinario_id">Veterinario *</label>
                <select id="veterinario_id" name="veterinario_id">
                    <option value="">-- Seleccione --</option>
                    @foreach ($veterinarios as $veterinario)
                        <option value="{{ $veterinario->id }}" @selected(old('veterinario_id') == $veterinario->id)>{{ $veterinario->name }}</option>
                    @endforeach
                </select>
                @error('veterinario_id') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="fila">
                <div class="campo">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" min="{{ date('Y-m-d') }}">
                    @error('fecha') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="hora">Hora *</label>
                    <input type="time" id="hora" name="hora" value="{{ old('hora') }}">
                    @error('hora') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="campo">
                <label for="motivo">Motivo de la cita *</label>
                <textarea id="motivo" name="motivo" rows="3">{{ old('motivo') }}</textarea>
                @error('motivo') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primario">Solicitar</button>
            <a href="{{ route('propietario.citas.index') }}" class="btn btn-secundario">Cancelar</a>
        </form>
    @endif
@endsection
