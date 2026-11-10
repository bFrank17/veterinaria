{{-- Resumen de errores de validación --}}
@if ($errors->any())
    <div class="alerta-error">
        <strong>Revisa los datos ingresados:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
