<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        $materias = [
            ['codigo' => 'ITI-621', 'nombre' => 'Tecnologías y Sistemas Web III', 'creditos' => 4],
            ['codigo' => 'ITI-511', 'nombre' => 'Bases de Datos II', 'creditos' => 4],
            ['codigo' => 'ITI-431', 'nombre' => 'Ingeniería de Software', 'creditos' => 3],
            ['codigo' => 'MAT-201', 'nombre' => 'Matemática Discreta', 'creditos' => 3],
            ['codigo' => 'ITI-521', 'nombre' => 'Redes de Computadoras', 'creditos' => 4],
        ];

        foreach ($materias as $materia) {
            Materia::updateOrCreate(['codigo' => $materia['codigo']], $materia);
        }
    }
}
