<div class="campo">
    <label for="name">Nombre completo *</label>
    <input type="text" id="name" name="name" value="{{ old('name', $usuario->name ?? '') }}">
    @error('name') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="email">Correo electrónico *</label>
    <input type="email" id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}">
    @error('email') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="rol">Tipo de usuario *</label>
    <select id="rol" name="rol">
        <option value="">-- Seleccione --</option>
        @foreach ($roles as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('rol', $usuario->rol ?? '') == $valor)>{{ $texto }}</option>
        @endforeach
    </select>
    @error('rol') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="fila">
    <div class="campo">
        <label for="password">Contraseña {{ isset($usuario) ? '(dejar vacío para no cambiarla)' : '*' }}</label>
        <input type="password" id="password" name="password">
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="password_confirmation">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation">
    </div>
</div>
