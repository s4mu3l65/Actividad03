<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios del sistema: son quienes se autentican contra la API.
        // La contraseña es solo para el laboratorio local.
        User::firstOrCreate(
            ['email' => 'estudiante@correo.com'],
            ['name' => 'Juan Pérez', 'password' => Hash::make('12345678')]
        );

        User::firstOrCreate(
            ['email' => 'profesor@correo.com'],
            ['name' => 'Profesor de Prueba', 'password' => Hash::make('12345678')]
        );

        // Materias
        $materias = collect([
            ['ITI-111', 'Programación I', 4],
            ['ITI-211', 'Bases de Datos', 4],
            ['ITI-311', 'Estructuras de Datos', 4],
            ['ITI-621', 'Tecnologías y Sistemas Web III', 4],
            ['MAT-101', 'Matemática Discreta', 3],
        ])->map(fn (array $m) => Materia::firstOrCreate(
            ['codigo' => $m[0]],
            ['nombre' => $m[1], 'creditos' => $m[2]]
        ));

        // Estudiantes fijos (siempre los mismos, para que las pruebas sean predecibles)
        collect([
            ['juan@correo.com', 'Juan', 'Pérez', '1-1111-1111', '2002-03-15'],
            ['maria@correo.com', 'María', 'Rodríguez', '2-2222-2222', '2001-07-22'],
            ['luis@correo.com', 'Luis', 'Mora', '3-3333-3333', '2003-11-05'],
        ])->each(fn (array $e) => Estudiante::firstOrCreate(
            ['correo' => $e[0]],
            [
                'nombre' => $e[1],
                'apellidos' => $e[2],
                'identificacion' => $e[3],
                'fecha_nacimiento' => $e[4],
            ]
        ));

        // Estudiantes adicionales con factory, hasta completar 10
        $faltantes = 10 - Estudiante::count();
        if ($faltantes > 0) {
            Estudiante::factory()->count($faltantes)->create();
        }

        // Matrículas: cada estudiante sin matrículas recibe dos materias
        Estudiante::all()->each(function (Estudiante $estudiante) use ($materias) {
            if ($estudiante->matriculas()->exists()) {
                return;
            }

            $materias->random(2)->each(fn (Materia $materia) => Matricula::firstOrCreate(
                [
                    'estudiante_id' => $estudiante->id,
                    'materia_id' => $materia->id,
                    'periodo' => '2026-03',
                ],
                ['fecha_matricula' => '2026-03-02']
            ));
        });
    }
}
