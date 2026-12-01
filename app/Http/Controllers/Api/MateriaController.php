<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'consumer' => $request->attributes->get('api_client')?->nombre,
            'data' => Materia::orderBy('codigo')->get(),
        ]);
    }
}
