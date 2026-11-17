@extends('layouts.plantilla')

@section('titulo', 'Editar usuario')

@section('contenido')
    <h1>Editar a {{ $usuario->name }}</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" class="tarjeta formulario">
        @csrf
        @method('PUT')

        @include('admin.usuarios._form')

        <button type="submit" class="btn btn-primario">Guardar cambios</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
