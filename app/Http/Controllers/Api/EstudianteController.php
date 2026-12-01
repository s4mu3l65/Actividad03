<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    // GET /api/estudiantes
    public function index(): JsonResponse
    {
        return response()->json(
            Estudiante::orderBy('id')->paginate(10)
        );
    }

    // GET /api/estudiantes/{estudiante}
    public function show(Estudiante $estudiante): JsonResponse
    {
        return response()->json(['data' => $estudiante]);
    }

    // POST /api/estudiantes
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:150', 'unique:estudiantes,correo'],
            'identificacion' => ['required', 'string', 'max:30', 'unique:estudiantes,identificacion'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
        ]);

        $estudiante = Estudiante::create($data);

        return response()->json([
            'message' => 'Estudiante registrado correctamente',
            'data' => $estudiante,
        ], 201);
    }

    // PUT/PATCH /api/estudiantes/{estudiante}
    public function update(Request $request, Estudiante $estudiante): JsonResponse
    {
        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:150'],
            'correo' => [
                'sometimes', 'required', 'email', 'max:150',
                Rule::unique('estudiantes', 'correo')->ignore($estudiante->id),
            ],
            'identificacion' => [
                'sometimes', 'required', 'string', 'max:30',
                Rule::unique('estudiantes', 'identificacion')->ignore($estudiante->id),
            ],
            'fecha_nacimiento' => ['sometimes', 'required', 'date', 'before:today'],
        ]);

        $estudiante->update($data);

        return response()->json([
            'message' => 'Estudiante actualizado correctamente',
            'data' => $estudiante->fresh(),
        ]);
    }

    // DELETE /api/estudiantes/{estudiante}
    public function destroy(Estudiante $estudiante): JsonResponse
    {
        $estudiante->delete();

        return response()->json([
            'message' => 'Estudiante eliminado correctamente',
        ]);
    }
}
