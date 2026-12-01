<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        return response()->json(Estudiante::all());
    }

    public function show($id)
    {
        return response()->json(Estudiante::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'correo' => 'required|email|unique:estudiantes,correo',
            'identificacion' => 'required|string|max:30|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date|before:today',
        ]);

        return response()->json(Estudiante::create($data), 201);
    }
}