# VetSystem – Sistema de Gestión de Clínica Veterinaria

Proyecto del curso **Lenguaje de Programación III** (UDH) · Docente: Mg. Omar Sulca Correa
**Hito 1:** autenticación, vistas sin consultas a BD, navegación por tipo de usuario y paleta de colores.

## Tecnologías
- Laravel 13 + Starter Kit **Livewire** (autenticación con Laravel Fortify)
- Blade (`@extends`, `@section`, `@include`) para las vistas del sistema
- SQLite / MySQL

## Instalación
```bash
git clone <url-del-repositorio>
cd veterinaria
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
composer run dev        # o: php artisan serve
```
La aplicación queda en http://localhost:8000

## Tipos de usuario
| Tipo | Descripción |
|---|---|
| Invitado | Ve la página de bienvenida, el login y el registro. |
| Administrador | Gestiona usuarios y el catálogo de medicamentos. |
| Veterinario | Ve su agenda, registra consultas y emite recetas. |
| Propietario | Registra sus mascotas y solicita citas. Los usuarios que se registran desde la web son propietarios. |

## Credenciales de prueba (creadas con `UserSeeder`)
> Solo datos de prueba.

| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | admin@vetsystem.test | password |
| Veterinario | veterinario@vetsystem.test | password |
| Propietario | propietario@vetsystem.test | password |

## Estructura principal
```
app/Http/Controllers/
    InicioController.php, DashboardController.php
    Admin/        UsuarioController, MedicamentoController
    Veterinario/  AgendaController, ConsultaController, RecetaController
    Propietario/  MascotaController, CitaController
app/Http/Middleware/VerificarRol.php      -> alias 'rol' (403 si el tipo no corresponde)
resources/views/layouts/plantilla.blade.php -> layout común (encabezado, menú, pie)
resources/views/partials/                 -> encabezado, menu (@auth/@guest/rol), pie
resources/views/admin/ veterinario/ propietario/  -> vistas por módulo
public/css/branding.css                   -> paleta en variables CSS
docs/                                     -> branding, navegación, bitácora y evidencias
```

## Notas del Hito 1
- Las tablas usan **arreglos estáticos definidos en el controlador**; no hay consultas a la BD (Eloquent / `DB::`) en esas vistas ni en sus controladores.
- Los formularios tienen `@csrf`, validación y muestran errores con `@error`, pero **todavía no guardan** datos.
- Rutas protegidas con `auth` y `rol:<tipo>`: un invitado es enviado al login y un usuario de otro tipo recibe **403**.
- Documentación: [Branding](docs/branding.md) · [Matriz de navegación](docs/navegacion.md) · [Bitácora](docs/bitacora.md)
