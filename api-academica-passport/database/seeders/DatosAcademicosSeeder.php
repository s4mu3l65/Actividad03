<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;
use Illuminate\Database\Seeder;

class DatosAcademicosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Estudiantes
        $estudiante1 = Estudiante::updateOrCreate(
            ['identificacion' => '100000001'],
            [
                'nombre' => 'Ana',
                'apellidos' => 'Rodriguez Mora',
                'correo' => 'ana@example.com',
                'fecha_nacimiento' => '2003-05-15',
            ]
        );

        $estudiante2 = Estudiante::updateOrCreate(
            ['identificacion' => '100000002'],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Vargas Solis',
                'correo' => 'carlos@example.com',
                'fecha_nacimiento' => '2002-08-20',
            ]
        );

        $estudiante3 = Estudiante::updateOrCreate(
            ['identificacion' => '100000003'],
            [
                'nombre' => 'Maria',
                'apellidos' => 'Lopez Castro',
                'correo' => 'maria@example.com',
                'fecha_nacimiento' => '2004-02-10',
            ]
        );

        // Materias
        $materia1 = Materia::updateOrCreate(
            ['codigo' => 'ITI-621'],
            [
                'nombre' => 'Tecnologias y Sistemas Web III',
                'creditos' => 4,
            ]
        );

        $materia2 = Materia::updateOrCreate(
            ['codigo' => 'ITI-522'],
            [
                'nombre' => 'Computacion en la Nube',
                'creditos' => 3,
            ]
        );

        $materia3 = Materia::updateOrCreate(
            ['codigo' => 'ITI-625'],
            [
                'nombre' => 'Integrador',
                'creditos' => 4,
            ]
        );

        // Matriculas
        Matricula::updateOrCreate(
            [
                'estudiante_id' => $estudiante1->id,
                'materia_id' => $materia1->id,
                'periodo' => '2026-3C',
            ],
            ['fecha_matricula' => '2026-09-07']
        );

        Matricula::updateOrCreate(
            [
                'estudiante_id' => $estudiante1->id,
                'materia_id' => $materia2->id,
                'periodo' => '2026-3C',
            ],
            ['fecha_matricula' => '2026-09-07']
        );

        Matricula::updateOrCreate(
            [
                'estudiante_id' => $estudiante2->id,
                'materia_id' => $materia2->id,
                'periodo' => '2026-3C',
            ],
            ['fecha_matricula' => '2026-09-07']
        );

        Matricula::updateOrCreate(
            [
                'estudiante_id' => $estudiante3->id,
                'materia_id' => $materia3->id,
                'periodo' => '2026-3C',
            ],
            ['fecha_matricula' => '2026-09-07']
        );
    }
}