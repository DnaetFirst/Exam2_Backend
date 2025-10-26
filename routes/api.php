<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\V1\AuthController;
use App\Http\Controllers\V1\UsuarioController;
use App\Http\Controllers\V1\RolController;
use App\Http\Controllers\V1\PermisoController;
use App\Http\Controllers\V1\DocenteController;
use App\Http\Controllers\V1\MateriaController;
use App\Http\Controllers\V1\AulaController;
use App\Http\Controllers\V1\HorarioController;
use App\Http\Controllers\V1\CarreraController;
use App\Http\Controllers\V1\GestionController;
use App\Http\Controllers\V1\MateriaCarreraController;
use App\Http\Controllers\V1\GrupoController;
use App\Http\Controllers\V1\GrupoMateriaController;
use App\Http\Controllers\V1\GrupoMateriaHorarioController;
use App\Http\Controllers\V1\AsistenciaController;

Route::prefix('v1')->group(function () {
    // Auth
    Route::post('/auth/login',  [AuthController::class, 'login']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/auth/me',      [AuthController::class, 'me'])->middleware('auth:sanctum');

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('usuarios', UsuarioController::class);

        Route::apiResource('roles', RolController::class);
        Route::post('roles/{id}/permisos', [RolController::class, 'asignarPermisos']);
        Route::apiResource('permisos', PermisoController::class);

        Route::apiResource('docentes', DocenteController::class);
        Route::apiResource('materias', MateriaController::class);
        Route::apiResource('aulas',    AulaController::class);
        Route::apiResource('horarios', HorarioController::class);
        Route::apiResource('carreras', CarreraController::class);
        Route::apiResource('gestiones', GestionController::class);

        // Materia-Carrera puente
        Route::get('materia-carrera', [MateriaCarreraController::class, 'index']);
        Route::post('materia-carrera', [MateriaCarreraController::class, 'store']);
        Route::delete('materia-carrera', [MateriaCarreraController::class, 'destroy']);

        // Grupo / Grupo-Materia / GMH / Asistencia
        Route::apiResource('grupos', GrupoController::class);
        Route::apiResource('grupo-materia', GrupoMateriaController::class)->only(['index','store','destroy','show']);
        Route::apiResource('gmh', GrupoMateriaHorarioController::class);
        Route::apiResource('asistencias', AsistenciaController::class)->only(['index','store','show']);
        Route::post('asistencias/marcar', [AsistenciaController::class, 'marcar']);
    });
});
