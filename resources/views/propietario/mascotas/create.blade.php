@extends('layouts.plantilla')

@section('titulo', 'Registrar mascota')

@section('contenido')
    <h1>Registrar mascota</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('propietario.mascotas.store') }}" class="tarjeta formulario">
        @csrf

        @include('propietario.mascotas._form')

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('propietario.mascotas.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
