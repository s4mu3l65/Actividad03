<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Database\Eloquent\Factories\Factory;

class MatriculaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'estudiante_id' => Estudiante::factory(),
            'materia_id' => Materia::factory(),
            'periodo' => '2026-II',
            'fecha_matricula' => now()->toDateString(),
        ];
    }
}