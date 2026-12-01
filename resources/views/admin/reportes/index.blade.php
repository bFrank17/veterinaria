@extends('layouts.plantilla')

@section('titulo', 'Reportes')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Reportes</h1>
        <form method="GET" action="{{ route('admin.reportes.index') }}" class="filtro-fecha">
            <label for="desde">Desde</label>
            <input type="date" id="desde" name="desde" value="{{ $desde }}">
            <label for="hasta">Hasta</label>
            <input type="date" id="hasta" name="hasta" value="{{ $hasta }}">
            <button type="submit" class="btn btn-secundario btn-pequeno">Filtrar</button>
        </form>
    </div>

    @include('partials.errores')

    <p>Periodo: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</p>

    <div class="grid">
        @foreach (['pendiente', 'confirmada', 'atendida', 'cancelada'] as $estado)
            <div class="tarjeta indicador">
                <div>Citas {{ $estado }}s</div>
                <div class="valor">{{ $citasPorEstado[$estado] ?? 0 }}</div>
            </div>
        @endforeach
        <div class="tarjeta indicador">
            <div>Vacunas y desparasitaciones</div>
            <div class="valor">{{ $vacunasAplicadas }}</div>
        </div>
    </div>

    <h2>Citas por veterinario</h2>
    <table class="tabla">
        <thead>
            <tr>
                <th>Veterinario</th>
                <th>Citas asignadas</th>
                <th>Citas atendidas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($veterinarios as $veterinario)
                <tr>
                    <td>{{ $veterinario->name }}</td>
                    <td>{{ $veterinario->citas }}</td>
                    <td>{{ $veterinario->atendidas }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Medicamentos más recetados</h2>
    <table class="tabla">
        <thead>
            <tr>
                <th>Medicamento</th>
                <th>Recetas en el periodo</th>
                <th>Stock actual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento->nombreCompleto() }}</td>
                    <td>{{ $medicamento->recetas_count }}</td>
                    <td>{{ $medicamento->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
