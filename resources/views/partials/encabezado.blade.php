<header class="encabezado">
    <a href="{{ route('home') }}" class="marca">Vet<span>System</span></a>

    @auth
        <div class="usuario">
            Hola, {{ Auth::user()->name }}
            <span class="rol">{{ Auth::user()->rol }}</span>
        </div>
    @endauth

    @guest
        <div class="usuario">Clínica Veterinaria</div>
    @endguest
</header>
