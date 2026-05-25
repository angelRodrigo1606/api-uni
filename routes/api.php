<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\ProfesorController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me',      [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh',[AuthController::class, 'refresh']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::apiResource('estudiantes', EstudianteController::class);
    Route::get('estudiantes/{id}/cursos', [EstudianteController::class, 'cursos']);

    Route::apiResource('profesores', ProfesorController::class);

    Route::apiResource('direcciones', DireccionController::class);

    Route::apiResource('cursos', CursoController::class);
    Route::get('cursos/{id}/estudiantes', [CursoController::class, 'estudiantes']);

    Route::get('inscripciones', [InscripcionController::class, 'index']);
    Route::post('inscripciones', [InscripcionController::class, 'store']);
    Route::get('inscripciones/{estudiante_id}/{curso_id}', [InscripcionController::class, 'show']);
    Route::delete('inscripciones/{estudiante_id}/{curso_id}', [InscripcionController::class, 'destroy']);
});
