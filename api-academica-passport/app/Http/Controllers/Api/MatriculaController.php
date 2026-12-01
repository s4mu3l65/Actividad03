<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matricula;
use Illuminate\Http\JsonResponse;

class MatriculaController extends Controller
{
    /**
     * Listar matriculas.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Matricula::with([
                'estudiante',
                'materia',
            ])->get(),
        ], 200);
    }
}