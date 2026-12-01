@extends('layouts.plantilla')

@section('titulo', 'Vacunas')

@section('contenido')
    <div class="cabecera-pagina">
        <h1>Vacunas y desparasitaciones</h1>
        <a href="{{ route('veterinario.vacunaciones.create') }}" class="btn btn-primario">+ Registrar</a>
    </div>

    @if ($vacunaciones->isEmpty())
        <div class="tarjeta vacio">
            <p>Todavía no has registrado vacunas ni desparasitaciones.</p>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Aplicada</th>
                    <th>Mascota</th>
                    <th>Propietario</th>
                    <th>Tipo</th>
                    <th>Producto</th>
                    <th>Próxima dosis</th>
                    <th>Recordatorio</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vacunaciones as $vacunacion)
                    <tr>
                        <td>{{ $vacunacion->fecha_aplicacion->format('d/m/Y') }}</td>
                        <td>{{ $vacunacion->mascota->nombre }}</td>
                        <td>{{ $vacunacion->mascota->propietario->name }}</td>
                        <td>{{ $vacunacion->nombreTipo() }}</td>
                        <td>{{ $vacunacion->producto }}</td>
                        <td>{{ $vacunacion->proxima_dosis?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            @if ($vacunacion->recordatorio_enviado_at)
                                <span class="estado estado-confirmada">Enviado</span>
                            @elseif ($vacunacion->proxima_dosis)
                                <span class="estado estado-pendiente">Pendiente</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
