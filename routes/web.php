<?php

use App\Http\Controllers\Admin\MedicamentoController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Propietario\CitaController;
use App\Http\Controllers\Propietario\MascotaController;
use App\Http\Controllers\Propietario\RecetaController as RecetaPropietarioController;
use App\Http\Controllers\Veterinario\AgendaController;
use App\Http\Controllers\Veterinario\ConsultaController;
use App\Http\Controllers\Veterinario\RecetaController;
use App\Http\Controllers\Veterinario\VacunacionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas (invitado)
|--------------------------------------------------------------------------
*/
Route::get('/', [InicioController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Rutas privadas: cualquier usuario autenticado
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Módulo Administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('usuarios', UsuarioController::class)
            ->except('show')
            ->parameters(['usuarios' => 'usuario']);

        Route::resource('medicamentos', MedicamentoController::class)
            ->except('show');

        Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    });

/*
|--------------------------------------------------------------------------
| Módulo Veterinario
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:veterinario'])
    ->prefix('veterinario')
    ->name('veterinario.')
    ->group(function () {
        Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
        Route::patch('citas/{cita}/confirmar', [AgendaController::class, 'confirmar'])->name('citas.confirmar');

        Route::get('consultas', [ConsultaController::class, 'index'])->name('consultas.index');
        Route::get('citas/{cita}/atender', [ConsultaController::class, 'create'])->name('consultas.create');
        Route::post('citas/{cita}/atender', [ConsultaController::class, 'store'])->name('consultas.store');
        Route::get('consultas/{consulta}', [ConsultaController::class, 'show'])->name('consultas.show');

        Route::get('recetas', [RecetaController::class, 'index'])->name('recetas.index');
        Route::get('consultas/{consulta}/receta', [RecetaController::class, 'create'])->name('recetas.create');
        Route::post('consultas/{consulta}/receta', [RecetaController::class, 'store'])->name('recetas.store');
        Route::get('recetas/{receta}/imprimir', [RecetaController::class, 'imprimir'])->name('recetas.imprimir');

        Route::get('vacunaciones', [VacunacionController::class, 'index'])->name('vacunaciones.index');
        Route::get('vacunaciones/registrar', [VacunacionController::class, 'create'])->name('vacunaciones.create');
        Route::post('vacunaciones', [VacunacionController::class, 'store'])->name('vacunaciones.store');
    });

/*
|--------------------------------------------------------------------------
| Módulo Propietario (cliente) - Hito 2: datos reales
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:propietario'])
    ->prefix('propietario')
    ->name('propietario.')
    ->group(function () {
        // Mis mascotas
        Route::get('mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
        Route::get('mascotas/registrar', [MascotaController::class, 'create'])->name('mascotas.create');
        Route::post('mascotas', [MascotaController::class, 'store'])->name('mascotas.store');
        Route::get('mascotas/{mascota}', [MascotaController::class, 'show'])->name('mascotas.show');
        Route::get('mascotas/{mascota}/editar', [MascotaController::class, 'edit'])->name('mascotas.edit');
        Route::put('mascotas/{mascota}', [MascotaController::class, 'update'])->name('mascotas.update');

        // Mis citas
        Route::get('citas', [CitaController::class, 'index'])->name('citas.index');
        Route::get('citas/solicitar', [CitaController::class, 'create'])->name('citas.create');
        Route::post('citas', [CitaController::class, 'store'])->name('citas.store');
        Route::patch('citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');

        Route::get('recetas/{receta}/imprimir', [RecetaPropietarioController::class, 'imprimir'])->name('recetas.imprimir');
    });

require __DIR__.'/settings.php';
