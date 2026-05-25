<?php

namespace App\Repositories\Contracts;

use App\Models\Estudiante;
use Illuminate\Database\Eloquent\Collection;

interface EstudianteRepositoryInterface extends RepositoryInterface
{
    public function findWithRelations(int $id): ?Estudiante;
    public function cursosDeEstudiante(int $id): Collection;
}
