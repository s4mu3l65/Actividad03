<?php

/*
 * Rutas del negocio académico. Son IGUALES en los cinco proyectos.
 * No llevan middleware: cada proyecto las protege con su propio mecanismo
 * de autenticación desde routes/api.php (aquí, Sanctum).
 */

use App\Http\Controllers\Api\EstudianteController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\MatriculaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('estudiantes', EstudianteController::class);
Route::apiResource('materias', MateriaController::class)->only(['index', 'show']);
Route::apiResource('matriculas', MatriculaController::class)->only(['index', 'show']);
