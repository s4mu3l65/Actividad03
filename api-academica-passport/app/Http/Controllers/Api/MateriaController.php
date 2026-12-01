<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\JsonResponse;

class MateriaController extends Controller
{
    /**
     * Listar materias.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Materia::all(),
        ], 200);
    }
}