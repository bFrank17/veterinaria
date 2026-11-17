# VetSystem – Sistema de Gestión de Clínica Veterinaria

Proyecto del curso **Lenguaje de Programación III** (UDH) · Docente: Mg. Omar Sulca Correa
**Hito 1:** autenticación, vistas sin consultas a BD, navegación por tipo de usuario y paleta de colores.
**Hito 2:** módulo principal del cliente (propietario) con datos reales: Mis mascotas y Mis citas.
**Hito 3:** módulos del veterinario y del administrador con datos reales (avance del 85%).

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
php artisan migrate --seed        # si ya tenías la BD del Hito 1: php artisan migrate:fresh --seed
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
| Veterinario 2 | lmendoza@vetsystem.test | password |
| Propietario | propietario@vetsystem.test | password |
| Propietario 2 | mtorres@vetsystem.test | password |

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

## Hito 2 – Módulo principal del cliente
El cliente del sistema es el **propietario de mascotas**. Su módulo trabaja con la base de datos (modelos `Mascota` y `Cita`):

| Funcionalidad | Ruta | Capas |
|---|---|---|
| Listado de mis mascotas | `GET /propietario/mascotas` | `MascotaController@index` → `Mascota::listarDelPropietario()` → `propietario/mascotas/index` |
| Registrar mascota | `GET/POST /propietario/mascotas/registrar` | `MascotaController@create/store` → `mascotas` |
| Detalle e historial | `GET /propietario/mascotas/{mascota}` | `MascotaController@show` (403 si no es su mascota) |
| Editar mascota | `GET/PUT /propietario/mascotas/{mascota}/editar` | `MascotaController@edit/update` |
| Mis citas (filtro por estado) | `GET /propietario/citas` | `CitaController@index` → `Cita::listarDelPropietario()` |
| Solicitar cita | `GET/POST /propietario/citas/solicitar` | `CitaController@create/store` → valida horario con `Cita::horarioOcupado()` |
| Cancelar cita | `PATCH /propietario/citas/{cita}/cancelar` | `CitaController@cancelar` |

- Datos de prueba: `MascotaSeeder` (2 mascotas y 3 citas para `propietario@vetsystem.test`, y una mascota de otro propietario).
- Documentación del hito: [Avance](docs/hito2/avance.md) · [Casos de prueba](docs/hito2/pruebas.md) · [Evidencias](docs/hito2/evidencias/LEEME.md) · Informe en `docs/hito2/`.

## Hito 3 – Veterinario y administrador
| Rol | Funcionalidades |
|---|---|
| Veterinario | Agenda con filtro por fecha, confirmar cita, atender cita (consulta con historial clínico), emitir recetas con control de stock, listado de consultas y recetas |
| Administrador | CRUD de usuarios (con filtro por rol) y de medicamentos (con búsqueda y aviso de stock bajo) |
| Propietario | Ve el historial clínico y las recetas de cada mascota |

Tablas nuevas: `medicamentos`, `consultas`, `recetas`. Datos de prueba: `MedicamentoSeeder` y `ConsultaSeeder`.

El script de la base de datos está en `database/script.sql`. Para regenerarlo después de migrar:
```bash
mysqldump -u root --no-data veterinaria > database/script.sql
```

Documentación del hito: [Avance](docs/hito3/avance.md) · [Pruebas](docs/hito3/pruebas.md) · [Errores](docs/hito3/errores.md) · [Plan](docs/hito3/plan.md) · [Capturas](docs/hito3/capturas/LEEME.md)
