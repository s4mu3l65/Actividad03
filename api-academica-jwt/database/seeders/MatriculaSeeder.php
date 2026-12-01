<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        $ana = Estudiante::where(
            'identificacion', '100000001'
        )->firstOrFail();

        $luis = Estudiante::where(
            'identificacion', '100000002'
        )->firstOrFail();

        $maria = Estudiante::where(
            'identificacion', '100000003'
        )->firstOrFail();

        $programacion = Materia::where(
            'codigo', 'ITI-101'
        )->firstOrFail();

        $basesDatos = Materia::where(
            'codigo', 'ITI-102'
        )->firstOrFail();

        $redes = Materia::where(
            'codigo', 'ITI-103'
        )->firstOrFail();

        $matriculas = [
            [$ana->id, $programacion->id],
            [$ana->id, $basesDatos->id],
            [$luis->id, $redes->id],
            [$maria->id, $programacion->id],
        ];

        foreach ($matriculas as [$estudianteId, $materiaId]) {
            Matricula::updateOrCreate(
                [
                    'estudiante_id' => $estudianteId,
                    'materia_id' => $materiaId,
                    'periodo' => '2026-3C',
                ],
                [
                    'fecha_matricula' => '2026-09-01',
                ]
            );
        }
    }
}