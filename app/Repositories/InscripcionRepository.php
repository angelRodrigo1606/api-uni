<?php

namespace App\Repositories;

use App\Models\Inscripcion;
use App\Repositories\Contracts\InscripcionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class InscripcionRepository implements InscripcionRepositoryInterface
{
    public function __construct(private readonly Inscripcion $model) {}

    public function all(): Collection
    {
        return $this->model->with(['estudiante', 'curso'])->get();
    }

    public function find(int $estudianteId, int $cursoId): ?Inscripcion
    {
        return $this->model
            ->where('estudiante_id', $estudianteId)
            ->where('curso_id', $cursoId)
            ->first();
    }

    public function create(array $data): Inscripcion
    {
        return $this->model->create($data);
    }

    public function delete(int $estudianteId, int $cursoId): bool
    {
        return (bool) $this->model
            ->where('estudiante_id', $estudianteId)
            ->where('curso_id', $cursoId)
            ->delete();
    }
}
