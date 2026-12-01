<?php

use App\Http\Controllers\Api\MateriaController;
use App\Http\Middleware\ValidateApiKey;
use Illuminate\Support\Facades\Route;

// Ruta pública: no requiere API Key.
Route::get('/ping', fn () => response()->json(['message' => 'API académica operativa']));

// Rutas protegidas por API Key (encabezado X-API-Key).
Route::middleware(ValidateApiKey::class)->group(function () {
    Route::get('/materias', [MateriaController::class, 'index']);
});
