<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use Illuminate\Database\Seeder;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        Estudiante::updateOrCreate(
            ['identificacion' => '100000001'],
            [
                'nombre' => 'Ana',
                'apellidos' => 'Mora Vargas',
                'correo' => 'ana@academia.test',
                'fecha_nacimiento' => '2003-05-15',
            ]
        );

        Estudiante::updateOrCreate(
            ['identificacion' => '100000002'],
            [
                'nombre' => 'Luis',
                'apellidos' => 'Rojas Castro',
                'correo' => 'luis@academia.test',
                'fecha_nacimiento' => '2002-08-20',
            ]
        );

        Estudiante::updateOrCreate(
            ['identificacion' => '100000003'],
            [
                'nombre' => 'Maria',
                'apellidos' => 'Solano Perez',
                'correo' => 'maria@academia.test',
                'fecha_nacimiento' => '2004-02-10',
            ]
        );
    }
}