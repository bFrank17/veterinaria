@extends('layouts.plantilla')

@section('titulo', 'Registrar vacuna')

@section('contenido')
    <h1>Registrar vacuna o desparasitación</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('veterinario.vacunaciones.store') }}" class="tarjeta formulario">
        @csrf

        <div class="fila">
            <div class="campo">
                <label for="mascota_id">Mascota *</label>
                <select id="mascota_id" name="mascota_id">
                    <option value="">-- Seleccione --</option>
                    @foreach ($mascotas as $mascota)
                        <option value="{{ $mascota->id }}" @selected(old('mascota_id', $mascotaElegida) == $mascota->id)>
                            {{ $mascota->nombre }} ({{ $mascota->especie }}) - {{ $mascota->propietario->name }}
                        </option>
                    @endforeach
                </select>
                @error('mascota_id') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo">
                    <option value="">-- Seleccione --</option>
                    @foreach ($tipos as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('tipo') == $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
                @error('tipo') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="producto">Producto aplicado *</label>
            <input type="text" id="producto" name="producto" value="{{ old('producto') }}" placeholder="Ej. Vacuna antirrábica">
            @error('producto') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="fila">
            <div class="campo">
                <label for="fecha_aplicacion">Fecha de aplicación *</label>
                <input type="date" id="fecha_aplicacion" name="fecha_aplicacion" value="{{ old('fecha_aplicacion', date('Y-m-d')) }}">
                @error('fecha_aplicacion') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="proxima_dosis">Próxima dosis</label>
                <input type="date" id="proxima_dosis" name="proxima_dosis" value="{{ old('proxima_dosis') }}">
                @error('proxima_dosis') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="observaciones">Observaciones</label>
            <input type="text" id="observaciones" name="observaciones" value="{{ old('observaciones') }}">
            @error('observaciones') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('veterinario.vacunaciones.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
