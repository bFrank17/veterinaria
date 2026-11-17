@extends('layouts.plantilla')

@section('titulo', 'Nuevo medicamento')

@section('contenido')
    <h1>Registrar medicamento</h1>

    @include('partials.errores')

    <form method="POST" action="{{ route('admin.medicamentos.store') }}" class="tarjeta formulario">
        @csrf

        @include('admin.medicamentos._form')

        <button type="submit" class="btn btn-primario">Guardar</button>
        <a href="{{ route('admin.medicamentos.index') }}" class="btn btn-secundario">Cancelar</a>
    </form>
@endsection
