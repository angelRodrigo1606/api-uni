<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use Illuminate\Database\Seeder;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        $estudiantes = [
            ['nombre' => 'Ana García'],
            ['nombre' => 'Carlos López'],
            ['nombre' => 'María Martínez'],
            ['nombre' => 'Juan Rodríguez'],
            ['nombre' => 'Laura Sánchez'],
            ['nombre' => 'Pedro Hernández'],
            ['nombre' => 'Sofía Torres'],
            ['nombre' => 'Miguel Flores'],
        ];

        foreach ($estudiantes as $estudiante) {
            Estudiante::create($estudiante);
        }
    }
}
