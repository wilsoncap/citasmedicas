<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitaMedicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Src\CitasMedicas\Modelos\CitaMedica::create([
            'fecha' => now(),
            'doctor_id' => 1,
            'paciente_id' => 1,
        ]);

        \App\Src\CitasMedicas\Modelos\CitaMedica::create([
            'fecha' => now()->addDays(1),
            'doctor_id' => 2,
            'paciente_id' => 2,
        ]);
    }
}
