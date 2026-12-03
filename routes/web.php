<?php

use App\Http\Controllers\AlertaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ResponsableController;
use App\Http\Controllers\TipoEquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\RolMiddleware;
use Illuminate\Support\Facades\Route;

// ---------- Inicio de sesión ----------

Route::get(
    '/login',
    [AuthController::class, 'mostrarLogin']
)
    ->name('login')
    ->middleware('guest');

Route::post(
    '/login',
    [AuthController::class, 'login']
)
    ->name('login.entrar')
    ->middleware('guest');

// ---------- Requiere iniciar sesión ----------

Route::middleware('auth')->group(function () {

    Route::get(
        '/',
        fn () => redirect()->route('dashboard')
    );

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )->name('logout');

    // ===== Administrador y Técnico =====

    Route::middleware(
        RolMiddleware::class . ':Administrador,Técnico'
    )->group(function () {

        // Registro de equipos.
        Route::resource('equipos', EquipoController::class)
            ->only(['create', 'store']);

        // Registro de mantenimientos.
        // update conserva el bloqueo 403 del controlador.
        Route::resource(
            'mantenimientos',
            MantenimientoController::class
        )->only(['create', 'store', 'update']);

        // Publicación de comentarios.
        Route::post(
            'mantenimientos/{mantenimiento}/comentarios',
            [MantenimientoController::class, 'comentar']
        )->name('mantenimientos.comentar');

        // Se conserva el acceso actual al listado y la edición.
        // La creación de responsables queda solo para Administrador.
        Route::resource(
            'responsables',
            ResponsableController::class
        )->only(['index', 'edit', 'update']);
    });

    // ===== Solo Administrador =====

    Route::middleware(
        RolMiddleware::class . ':Administrador'
    )->group(function () {

        // Edición de equipos.
        Route::resource('equipos', EquipoController::class)
            ->only(['edit', 'update']);

        // Baja de equipos.
        Route::post(
            'equipos/{equipo}/baja',
            [EquipoController::class, 'darDeBaja']
        )->name('equipos.baja');

        // Eliminación de mantenimientos.
        Route::delete(
            'mantenimientos/{mantenimiento}',
            [MantenimientoController::class, 'destroy']
        )->name('mantenimientos.destroy');

        // Solo Administrador puede crear responsables.
        Route::resource(
            'responsables',
            ResponsableController::class
        )->only(['create', 'store']);

        Route::delete(
            'responsables/{responsable}',
            [ResponsableController::class, 'destroy']
        )->name('responsables.destroy');

        // Administración de ubicaciones.
        Route::resource(
            'ubicaciones',
            UbicacionController::class
        )
            ->only(['create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['ubicaciones' => 'ubicacion']);

        // Administración de tipos de equipo.
        Route::resource(
            'tipos-equipo',
            TipoEquipoController::class
        )
            ->only(['create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['tipos-equipo' => 'tipo'])
            ->names('tipos');

        // Administración de usuarios.
        Route::resource(
            'usuarios',
            UsuarioController::class
        )
            ->except(['show'])
            ->parameters(['usuarios' => 'usuario']);

        // Parámetros de obsolescencia.
        Route::get(
            'parametros',
            [ParametroController::class, 'index']
        )->name('parametros.index');

        Route::put(
            'parametros',
            [ParametroController::class, 'update']
        )->name('parametros.update');
    });

    // ===== Lectura de equipos: todos los roles autenticados =====

    Route::get(
        'equipos/{equipo}/qr',
        [EquipoController::class, 'qr']
    )->name('equipos.qr');

    Route::get(
        'equipos/{equipo}/pdf',
        [EquipoController::class, 'pdf']
    )->name('equipos.pdf');

    Route::resource('equipos', EquipoController::class)
        ->only(['index', 'show']);

    // ===== Lectura de mantenimientos =====
    // edit muestra el detalle y los comentarios, no un formulario editable.

    Route::resource(
        'mantenimientos',
        MantenimientoController::class
    )->only(['index', 'edit']);

    // ===== Lectura de ubicaciones =====

    Route::get(
        'ubicaciones',
        [UbicacionController::class, 'index']
    )->name('ubicaciones.index');

    Route::get(
        'ubicaciones/{ubicacion}',
        [UbicacionController::class, 'show']
    )->name('ubicaciones.show');

    // ===== Lectura de tipos de equipo =====

    Route::get(
        'tipos-equipo',
        [TipoEquipoController::class, 'index']
    )->name('tipos.index');

    Route::get(
        'tipos-equipo/{tipo}',
        [TipoEquipoController::class, 'show']
    )->name('tipos.show');

    // ===== Detalle de responsables: Administrador y Técnico =====

    Route::get(
        'responsables/{responsable}',
        [ResponsableController::class, 'show']
    )
        ->middleware(
            RolMiddleware::class . ':Administrador,Técnico'
        )
        ->name('responsables.show');

    // ===== Alertas =====

    Route::get(
        'alertas',
        [AlertaController::class, 'index']
    )->name('alertas.index');

    // ===== Reportes =====

    Route::get(
        'reportes',
        [ReporteController::class, 'index']
    )->name('reportes.index');

    Route::get(
        'reportes/equipos.csv',
        [ReporteController::class, 'exportarCsv']
    )->name('reportes.csv');

    Route::get(
        'reportes/equipos.pdf',
        [ReporteController::class, 'exportarPdf']
    )->name('reportes.pdf');
});