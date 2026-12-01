<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matricula;
use Illuminate\Http\JsonResponse;

class MatriculaController extends Controller
{
    // GET /api/matriculas
    public function index(): JsonResponse
    {
        return response()->json(
            Matricula::with([
                'estudiante:id,nombre,apellidos,correo',
                'materia:id,codigo,nombre',
            ])->orderBy('id')->paginate(10)
        );
    }

    // GET /api/matriculas/{matricula}
    public function show(Matricula $matricula): JsonResponse
    {
        return response()->json([
            'data' => $matricula->load([
                'estudiante:id,nombre,apellidos,correo',
                'materia:id,codigo,nombre',
            ]),
        ]);
    }
}
