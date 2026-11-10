{{-- Campos compartidos por "Registrar mascota" y "Editar mascota" --}}
<div class="campo">
    <label for="nombre">Nombre *</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $mascota->nombre ?? '') }}">
    @error('nombre') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="fila">
    <div class="campo">
        <label for="especie">Especie *</label>
        <select id="especie" name="especie">
            <option value="">-- Seleccione --</option>
            @foreach ($especies as $especie)
                <option value="{{ $especie }}" @selected(old('especie', $mascota->especie ?? '') == $especie)>{{ $especie }}</option>
            @endforeach
        </select>
        @error('especie') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="raza">Raza</label>
        <input type="text" id="raza" name="raza" value="{{ old('raza', $mascota->raza ?? '') }}">
        @error('raza') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="fila">
    <div class="campo">
        <label for="sexo">Sexo *</label>
        <select id="sexo" name="sexo">
            <option value="">-- Seleccione --</option>
            <option value="macho" @selected(old('sexo', $mascota->sexo ?? '') == 'macho')>Macho</option>
            <option value="hembra" @selected(old('sexo', $mascota->sexo ?? '') == 'hembra')>Hembra</option>
        </select>
        @error('sexo') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="fecha_nacimiento">Fecha de nacimiento *</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', isset($mascota) ? $mascota->fecha_nacimiento->format('Y-m-d') : '') }}">
        @error('fecha_nacimiento') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo">
    <label for="peso">Peso (kg)</label>
    <input type="number" step="0.1" id="peso" name="peso" value="{{ old('peso', $mascota->peso ?? '') }}">
    @error('peso') <span class="error">{{ $message }}</span> @enderror
</div>
