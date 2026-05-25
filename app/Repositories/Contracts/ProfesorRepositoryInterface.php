<?php

namespace App\Repositories\Contracts;

use App\Models\Profesor;

interface ProfesorRepositoryInterface extends RepositoryInterface
{
    public function findWithCursos(int $id): ?Profesor;
}
