<?php

namespace Database\Seeders;

use App\Models\Curso;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = [
            ['titulo' => 'Matemáticas I',       'profesor_id' => 1],
            ['titulo' => 'Física General',       'profesor_id' => 1],
            ['titulo' => 'Programación Web',     'profesor_id' => 3],
            ['titulo' => 'Base de Datos',        'profesor_id' => 3],
            ['titulo' => 'Cálculo Diferencial',  'profesor_id' => 2],
            ['titulo' => 'Inglés Técnico',       'profesor_id' => 4],
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }
    }
}
