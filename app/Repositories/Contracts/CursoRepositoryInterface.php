<?php

namespace App\Repositories\Contracts;

use App\Models\Curso;
use Illuminate\Database\Eloquent\Collection;

interface CursoRepositoryInterface extends RepositoryInterface
{
    public function findWithRelations(int $id): ?Curso;
    public function estudiantesDelCurso(int $id): Collection;
}
