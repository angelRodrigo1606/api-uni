<?php

namespace App\Repositories\Contracts;

use App\Models\Inscripcion;
use Illuminate\Database\Eloquent\Collection;

interface InscripcionRepositoryInterface
{
    public function all(): Collection;
    public function find(int $estudianteId, int $cursoId): ?Inscripcion;
    public function create(array $data): Inscripcion;
    public function delete(int $estudianteId, int $cursoId): bool;
}
