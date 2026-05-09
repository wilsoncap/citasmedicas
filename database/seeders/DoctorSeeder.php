<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Src\Doctores\Modelos\Doctor::create([
            'nombre' => 'Dr. Gregory House',
            'telefono' => 123456789,
        ]);

        \App\Src\Doctores\Modelos\Doctor::create([
            'nombre' => 'Dra. Meredith Grey',
            'telefono' => 987654321,
        ]);
    }
}
