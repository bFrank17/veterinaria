@extends('layouts.plantilla')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <h1>Registrar usuario</h1>

    <form method="POST" action="{{ route('admin.usuarios.store') }}" class="tarjeta formulario">
        @csrf

        <div class="campo">
            <label for="name">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="rol">Tipo de usuario</label>
            <select id="rol" name="rol">
                <option value="">-- Seleccione --</option>
                @foreach ($roles as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('rol') == $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('rol') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="fila">
            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password">
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
        </div>

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
