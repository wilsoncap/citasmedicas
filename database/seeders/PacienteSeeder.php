<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Src\Pacientes\Modelos\Paciente::create([
            'nombre' => 'Juan Pérez',
            'telefono' => 555111222,
        ]);

        \App\Src\Pacientes\Modelos\Paciente::create([
            'nombre' => 'María García',
            'telefono' => 555333444,
        ]);
    }
}
