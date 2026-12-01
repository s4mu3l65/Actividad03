<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class EstudianteController extends Controller
{
    /**
     * Listar estudiantes.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Estudiante::all(),
        ], 200);
    }

    /**
     * Consultar un estudiante por ID.
     */
    public function show($id): JsonResponse
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'message' => 'Estudiante no encontrado.',
            ], 404);
        }

        return response()->json([
            'data' => $estudiante,
        ], 200);
    }

    /**
     * Registrar un estudiante.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:estudiantes,correo',
            'identificacion' => 'required|string|max:255|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date|before:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error de validacion.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $estudiante = Estudiante::create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'Estudiante registrado correctamente.',
            'data' => $estudiante,
        ], 201);
    }
}