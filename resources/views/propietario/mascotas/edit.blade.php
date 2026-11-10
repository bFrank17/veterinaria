@extends('layouts.plantilla')

@section('titulo', 'Editar mascota')

@section('contenido')
    <h1>Editar a {{ $mascota->nombre }}</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('propietario.mascotas.update', $mascota) }}" class="tarjeta formulario">
        @csrf
        @method('PUT')

        @include('propietario.mascotas._form')

        <button type="submit" class="btn btn-primario">Guardar cambios</button>
        <a href="{{ route('propietario.mascotas.show', $mascota) }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
