<?php

use App\Http\Controllers\Api\EstudianteController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\MatriculaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Todas las rutas estan protegidas con HTTP Basic.
// No hay /login ni /logout: las credenciales se envian en cada solicitud.
Route::middleware('basic.api')->group(function () {
    Route::get('/me', fn (Request $request) => response()->json($request->user()));

    Route::get('/estudiantes', [EstudianteController::class, 'index']);
    Route::get('/estudiantes/{id}', [EstudianteController::class, 'show']);
    Route::post('/estudiantes', [EstudianteController::class, 'store']);

    Route::get('/materias', [MateriaController::class, 'index']);
    Route::get('/matriculas', [MatriculaController::class, 'index']);
});