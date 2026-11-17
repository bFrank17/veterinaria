@extends('layouts.plantilla')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <h1>Registrar usuario</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('admin.usuarios.store') }}" class="tarjeta formulario">
        @csrf

        @include('admin.usuarios._form')

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
