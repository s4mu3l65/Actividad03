<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        return response()->json(
            Estudiante::all(),
            200
        );
    }

    public function show($id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'message' => 'Estudiante no encontrado'
            ], 404);
        }

        return response()->json($estudiante, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:estudiantes,correo',
            'identificacion' => 'required|string|max:255|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date|before:today',
        ]);

        $estudiante = Estudiante::create($datos);

        return response()->json([
            'message' => 'Estudiante creado correctamente',
            'data' => $estudiante
        ], 201);
    }
}