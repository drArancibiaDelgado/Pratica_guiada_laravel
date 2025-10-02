<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
#esto aumente 
use Illuminate\Support\Facades\DB;
#
class ProfesionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profesiones')->insert([
            ['nombre' => 'Ingeniero en Sistemas', 'descripcion' => 'Especialista en software y tecnología'],
            ['nombre' => 'Médico', 'descripcion' => 'Especialista en salud'],
            ['nombre' => 'Abogado', 'descripcion' => 'Especialista en leyes'],
            ['nombre' => 'Profesor', 'descripcion' => 'Docente en educación'],
        ]);
    }
}
