<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\JsonResponse;

class MateriaController extends Controller
{
    // GET /api/materias
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Materia::orderBy('codigo')->get(),
        ]);
    }

    // GET /api/materias/{materia}
    public function show(Materia $materia): JsonResponse
    {
        return response()->json(['data' => $materia]);
    }
}
