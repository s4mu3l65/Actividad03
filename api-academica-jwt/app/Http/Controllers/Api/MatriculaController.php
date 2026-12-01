<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matricula;

class MatriculaController extends Controller
{
    public function index()
    {
        $matriculas = Matricula::with([
            'estudiante',
            'materia'
        ])->get();

        return response()->json($matriculas, 200);
    }
}