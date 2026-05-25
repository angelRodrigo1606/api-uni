<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $inscripciones = [
            ['estudiante_id' => 1, 'curso_id' => 1],
            ['estudiante_id' => 1, 'curso_id' => 3],
            ['estudiante_id' => 2, 'curso_id' => 1],
            ['estudiante_id' => 2, 'curso_id' => 4],
            ['estudiante_id' => 3, 'curso_id' => 2],
            ['estudiante_id' => 3, 'curso_id' => 5],
            ['estudiante_id' => 4, 'curso_id' => 3],
            ['estudiante_id' => 4, 'curso_id' => 6],
            ['estudiante_id' => 5, 'curso_id' => 1],
            ['estudiante_id' => 5, 'curso_id' => 4],
            ['estudiante_id' => 6, 'curso_id' => 2],
            ['estudiante_id' => 7, 'curso_id' => 5],
            ['estudiante_id' => 7, 'curso_id' => 6],
            ['estudiante_id' => 8, 'curso_id' => 3],
        ];

        foreach ($inscripciones as $inscripcion) {
            Inscripcion::create($inscripcion);
        }
    }
}
