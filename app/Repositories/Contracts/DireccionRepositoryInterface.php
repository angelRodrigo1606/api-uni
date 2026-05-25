<?php

namespace App\Repositories\Contracts;

use App\Models\Direccion;

interface DireccionRepositoryInterface extends RepositoryInterface
{
    public function findByEstudiante(int $estudianteId): ?Direccion;
}
