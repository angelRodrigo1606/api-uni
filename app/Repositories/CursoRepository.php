<?php

namespace App\Repositories;

use App\Models\Curso;
use App\Repositories\Contracts\CursoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CursoRepository implements CursoRepositoryInterface
{
    public function __construct(private readonly Curso $model) {}

    public function all(): Collection
    {
        return $this->model->with('profesor')->get();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function findWithRelations(int $id): ?Curso
    {
        return $this->model->with(['profesor', 'estudiantes'])->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $curso = $this->model->find($id);
        $curso?->update($data);

        return $curso;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->destroy($id);
    }

    public function estudiantesDelCurso(int $id): Collection
    {
        return $this->model->find($id)?->estudiantes ?? Collection::make();
    }
}
