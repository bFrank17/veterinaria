<nav class="menu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'activo' : '' }}">Inicio</a>

    {{-- Menú del invitado --}}
    @guest
        <div class="derecha">
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        </div>
    @endguest

    {{-- Menú del usuario autenticado según su tipo --}}
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'activo' : '' }}">Dashboard</a>

        @if (Auth::user()->esAdministrador())
            <a href="{{ route('admin.usuarios.index') }}" class="{{ request()->routeIs('admin.usuarios.*') ? 'activo' : '' }}">Usuarios</a>
            <a href="{{ route('admin.medicamentos.index') }}" class="{{ request()->routeIs('admin.medicamentos.*') ? 'activo' : '' }}">Medicamentos</a>
            <a href="{{ route('admin.reportes.index') }}" class="{{ request()->routeIs('admin.reportes.*') ? 'activo' : '' }}">Reportes</a>
        @endif

        @if (Auth::user()->esVeterinario())
            <a href="{{ route('veterinario.agenda.index') }}" class="{{ request()->routeIs('veterinario.agenda.*') ? 'activo' : '' }}">Agenda</a>
            <a href="{{ route('veterinario.consultas.index') }}" class="{{ request()->routeIs('veterinario.consultas.*') ? 'activo' : '' }}">Consultas</a>
            <a href="{{ route('veterinario.recetas.index') }}" class="{{ request()->routeIs('veterinario.recetas.*') ? 'activo' : '' }}">Recetas</a>
            <a href="{{ route('veterinario.vacunaciones.index') }}" class="{{ request()->routeIs('veterinario.vacunaciones.*') ? 'activo' : '' }}">Vacunas</a>
        @endif

        @if (Auth::user()->esPropietario())
            <a href="{{ route('propietario.mascotas.index') }}" class="{{ request()->routeIs('propietario.mascotas.*') ? 'activo' : '' }}">Mis mascotas</a>
            <a href="{{ route('propietario.citas.index') }}" class="{{ request()->routeIs('propietario.citas.*') ? 'activo' : '' }}">Mis citas</a>
        @endif

        <div class="derecha">
            <a href="{{ route('profile.edit') }}">Mi perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>
    @endauth
</nav>
