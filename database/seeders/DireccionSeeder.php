<?php

namespace Database\Seeders;

use App\Models\Direccion;
use Illuminate\Database\Seeder;

class DireccionSeeder extends Seeder
{
    public function run(): void
    {
        $direcciones = [
            ['estudiante_id' => 1, 'ciudad' => 'Madrid'],
            ['estudiante_id' => 2, 'ciudad' => 'Barcelona'],
            ['estudiante_id' => 3, 'ciudad' => 'Sevilla'],
            ['estudiante_id' => 4, 'ciudad' => 'Valencia'],
            ['estudiante_id' => 5, 'ciudad' => 'Bilbao'],
            ['estudiante_id' => 6, 'ciudad' => 'Zaragoza'],
            ['estudiante_id' => 7, 'ciudad' => 'Málaga'],
            ['estudiante_id' => 8, 'ciudad' => 'Murcia'],
        ];

        foreach ($direcciones as $direccion) {
            Direccion::create($direccion);
        }
    }
}
