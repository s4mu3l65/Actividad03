<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EstudianteController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\MatriculaController;

// Autenticacion OAuth 2.0
Route::get('/me', [AuthController::class, 'me'])
    ->middleware('client');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('client');

// Estudiantes
Route::get('/estudiantes', [EstudianteController::class, 'index'])
    ->middleware('client:estudiantes:read');

Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
    ->middleware('client:estudiantes:read');

Route::post('/estudiantes', [EstudianteController::class, 'store'])
    ->middleware('client:estudiantes:create');

// Materias
Route::get('/materias', [MateriaController::class, 'index'])
    ->middleware('client:materias:read');

// Matriculas
Route::get('/matriculas', [MatriculaController::class, 'index'])
    ->middleware('client:matriculas:read');