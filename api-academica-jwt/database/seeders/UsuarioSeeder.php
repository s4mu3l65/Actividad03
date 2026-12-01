<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@academia.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin12345'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario@academia.test'],
            [
                'name' => 'Usuario de prueba',
                'password' => Hash::make('Usuario12345'),
            ]
        );
    }
}