<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        Materia::updateOrCreate(
            ['codigo' => 'ITI-101'],
            [
                'nombre' => 'Programacion',
                'creditos' => 4,
            ]
        );

        Materia::updateOrCreate(
            ['codigo' => 'ITI-102'],
            [
                'nombre' => 'Bases de Datos',
                'creditos' => 3,
            ]
        );

        Materia::updateOrCreate(
            ['codigo' => 'ITI-103'],
            [
                'nombre' => 'Redes de Computadoras',
                'creditos' => 4,
            ]
        );
    }
}