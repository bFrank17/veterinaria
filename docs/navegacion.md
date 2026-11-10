# Matriz de navegación

**Leyenda:** ✔ = acceso permitido · → login = redirige al inicio de sesión · 403 = acceso denegado

| Ruta | Nombre | Invitado | Administrador | Veterinario | Propietario | Middleware |
|---|---|---|---|---|---|---|
| `/` | home | ✔ | ✔ | ✔ | ✔ | — |
| `/login`, `/register` | login, register | ✔ | (redirige al dashboard) | (redirige) | (redirige) | guest |
| `/dashboard` | dashboard | → login | ✔ | ✔ | ✔ | auth |
| `/settings/profile` | profile.edit | → login | ✔ | ✔ | ✔ | auth |
| `/admin/usuarios` | admin.usuarios.index | → login | ✔ | 403 | 403 | auth, rol:administrador |
| `/admin/usuarios/crear` | admin.usuarios.create | → login | ✔ | 403 | 403 | auth, rol:administrador |
| `/admin/medicamentos` | admin.medicamentos.index | → login | ✔ | 403 | 403 | auth, rol:administrador |
| `/admin/medicamentos/crear` | admin.medicamentos.create | → login | ✔ | 403 | 403 | auth, rol:administrador |
| `/veterinario/agenda` | veterinario.agenda.index | → login | 403 | ✔ | 403 | auth, rol:veterinario |
| `/veterinario/consultas/registrar` | veterinario.consultas.create | → login | 403 | ✔ | 403 | auth, rol:veterinario |
| `/veterinario/recetas` | veterinario.recetas.index | → login | 403 | ✔ | 403 | auth, rol:veterinario |
| `/veterinario/recetas/emitir` | veterinario.recetas.create | → login | 403 | ✔ | 403 | auth, rol:veterinario |
| `/propietario/mascotas` | propietario.mascotas.index | → login | 403 | 403 | ✔ | auth, rol:propietario |
| `/propietario/mascotas/registrar` | propietario.mascotas.create | → login | 403 | 403 | ✔ | auth, rol:propietario |
| `/propietario/mascotas/{mascota}` | propietario.mascotas.show | → login | 403 | 403 | ✔ (solo sus mascotas) | auth, rol:propietario |
| `/propietario/mascotas/{mascota}/editar` | propietario.mascotas.edit | → login | 403 | 403 | ✔ (solo sus mascotas) | auth, rol:propietario |
| `/propietario/citas` | propietario.citas.index | → login | 403 | 403 | ✔ | auth, rol:propietario |
| `/propietario/citas/solicitar` | propietario.citas.create | → login | 403 | 403 | ✔ | auth, rol:propietario |
| `/propietario/citas/{cita}/cancelar` (PATCH) | propietario.citas.cancelar | → login | 403 | 403 | ✔ (solo sus citas) | auth, rol:propietario |

## Menú que ve cada tipo de usuario
| Tipo | Opciones del menú (`resources/views/partials/menu.blade.php`) |
|---|---|
| Invitado (`@guest`) | Inicio · Iniciar sesión · Registrarse |
| Administrador | Inicio · Dashboard · Usuarios · Medicamentos · Mi perfil · Cerrar sesión |
| Veterinario | Inicio · Dashboard · Agenda · Registrar consulta · Recetas · Mi perfil · Cerrar sesión |
| Propietario | Inicio · Dashboard · Mis mascotas · Mis citas · Mi perfil · Cerrar sesión |

## Cómo se protege
- `auth`: si no hay sesión, redirige a `/login`.
- `rol:<tipo>` (`App\Http\Middleware\VerificarRol`): si el usuario no es de ese tipo responde **403**, aunque escriba la URL directamente.
- En las vistas, `@auth`, `@guest` y `Auth::user()->esAdministrador()` (etc.) solo muestran u ocultan opciones; la seguridad real está en el middleware.
