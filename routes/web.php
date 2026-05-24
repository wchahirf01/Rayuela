<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CentroController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\Alumno\DashboardController as AlumnoDashboard;
use App\Http\Controllers\Alumno\ModuloController as AlumnoModulo;
use App\Http\Controllers\Alumno\TareaController as AlumnoTarea;
use App\Http\Controllers\Profesor\DashboardController as ProfesorDashboard;
use App\Http\Controllers\Profesor\ModuloController as ProfesorModulo;
use App\Http\Controllers\Profesor\AnuncioController;
use App\Http\Controllers\Profesor\MaterialController;
use App\Http\Controllers\Profesor\TareaController as ProfesorTarea;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ClaseController;
use App\Http\Controllers\Admin\ModuloController as AdminModulo;
use App\Http\Controllers\Admin\CentroAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'formulario'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/perfil', [PerfilController::class, 'editar'])->name('perfil');
    Route::post('/perfil', [PerfilController::class, 'actualizar']);
    Route::get('/centro', [CentroController::class, 'ver'])->name('centro');

    // Alumno
    Route::middleware('esAlumno')->prefix('alumno')->name('alumno.')->group(function () {
        Route::get('/dashboard', [AlumnoDashboard::class, 'index'])->name('dashboard');
        Route::get('/modulos', [AlumnoModulo::class, 'index'])->name('modulos');
        Route::get('/modulo/{modulo}', [AlumnoModulo::class, 'show'])->name('modulo');
        Route::get('/tarea/{tarea}', [AlumnoTarea::class, 'show'])->name('tarea');
        Route::post('/tarea/{tarea}/entregar', [AlumnoTarea::class, 'entregar'])->name('tarea.entregar');
        Route::get('/material/{material}/descargar', [MaterialController::class, 'descargar'])->name('material.descargar');
    });

    // Profesor
    Route::middleware('esProfesor')->prefix('profesor')->name('profesor.')->group(function () {
        Route::get('/dashboard', [ProfesorDashboard::class, 'index'])->name('dashboard');
        Route::get('/modulo/{modulo}', [ProfesorModulo::class, 'show'])->name('modulo');

        Route::post('/anuncio', [AnuncioController::class, 'store'])->name('anuncio.store');
        Route::get('/anuncio/{anuncio}/editar', [AnuncioController::class, 'editar'])->name('anuncio.editar');
        Route::put('/anuncio/{anuncio}', [AnuncioController::class, 'update'])->name('anuncio.update');
        Route::delete('/anuncio/{anuncio}', [AnuncioController::class, 'destroy'])->name('anuncio.destroy');

        Route::post('/material', [MaterialController::class, 'store'])->name('material.store');
        Route::get('/material/{material}/editar', [MaterialController::class, 'editar'])->name('material.editar');
        Route::put('/material/{material}', [MaterialController::class, 'update'])->name('material.update');
        Route::delete('/material/{material}', [MaterialController::class, 'destroy'])->name('material.destroy');
        Route::get('/material/{material}/descargar', [MaterialController::class, 'descargar'])->name('material.descargar');

        Route::post('/tarea', [ProfesorTarea::class, 'store'])->name('tarea.store');
        Route::get('/tarea/{tarea}/editar', [ProfesorTarea::class, 'editar'])->name('tarea.editar');
        Route::put('/tarea/{tarea}', [ProfesorTarea::class, 'update'])->name('tarea.update');
        Route::delete('/tarea/{tarea}', [ProfesorTarea::class, 'destroy'])->name('tarea.destroy');
        Route::get('/tarea/{tarea}/entregas', [ProfesorTarea::class, 'entregas'])->name('tarea.entregas');
        Route::post('/entrega/{entrega}/nota', [ProfesorTarea::class, 'ponerNota'])->name('entrega.nota');
        Route::get('/entrega/{entrega}/descargar', [ProfesorTarea::class, 'descargarEntrega'])->name('entrega.descargar');
    });

    // Admin
    Route::middleware('esAdmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios');
        Route::get('/usuarios/crear', [UsuarioController::class, 'crear'])->name('usuarios.crear');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

        Route::get('/clases', [ClaseController::class, 'index'])->name('clases');
        Route::post('/clases', [ClaseController::class, 'store'])->name('clases.store');
        Route::get('/clases/{clase}', [ClaseController::class, 'show'])->name('clases.show');
        Route::get('/clases/{clase}/editar', [ClaseController::class, 'editar'])->name('clases.editar');
        Route::put('/clases/{clase}', [ClaseController::class, 'update'])->name('clases.update');
        Route::delete('/clases/{clase}', [ClaseController::class, 'destroy'])->name('clases.destroy');
        Route::post('/clases/{clase}/matricular', [ClaseController::class, 'matricular'])->name('clases.matricular');
        Route::delete('/clases/{clase}/desmatricular/{alumno}', [ClaseController::class, 'desmatricular'])->name('clases.desmatricular');

        Route::get('/modulos', [AdminModulo::class, 'index'])->name('modulos');
        Route::post('/modulos', [AdminModulo::class, 'store'])->name('modulos.store');
        Route::get('/modulos/{modulo}/editar', [AdminModulo::class, 'editar'])->name('modulos.editar');
        Route::put('/modulos/{modulo}', [AdminModulo::class, 'update'])->name('modulos.update');
        Route::delete('/modulos/{modulo}', [AdminModulo::class, 'destroy'])->name('modulos.destroy');

        Route::get('/centro/editar', [CentroAdminController::class, 'editar'])->name('centro.editar');
        Route::put('/centro', [CentroAdminController::class, 'update'])->name('centro.update');
    });

});

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    $rol = auth()->user()->rol;
    if ($rol === 'alumno') {
        return redirect()->route('alumno.dashboard');
    } elseif ($rol === 'profesor') {
        return redirect()->route('profesor.dashboard');
    } elseif ($rol === 'administrador') {
        return redirect()->route('admin.usuarios');
    } else {
        return redirect()->route('login');
    }
});
