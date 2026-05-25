<?php

namespace Database\Seeders;

use App\Models\Profesor;
use Illuminate\Database\Seeder;

class ProfesorSeeder extends Seeder
{
    public function run(): void
    {
        $profesores = [
            ['nombre' => 'Dr. Roberto Vega'],
            ['nombre' => 'Dra. Carmen Ruiz'],
            ['nombre' => 'Ing. Fernando Díaz'],
            ['nombre' => 'Lic. Patricia Morales'],
        ];

        foreach ($profesores as $profesor) {
            Profesor::create($profesor);
        }
    }
}
