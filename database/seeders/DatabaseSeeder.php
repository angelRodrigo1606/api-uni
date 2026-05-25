<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EstudianteSeeder::class,
            ProfesorSeeder::class,
            CursoSeeder::class,
            DireccionSeeder::class,
            InscripcionSeeder::class,
        ]);
    }
}
