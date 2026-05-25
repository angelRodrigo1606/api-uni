<?php

namespace App\Repositories;

use App\Models\Profesor;
use App\Repositories\Contracts\ProfesorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ProfesorRepository implements ProfesorRepositoryInterface
{
    public function __construct(private readonly Profesor $model) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function findWithCursos(int $id): ?Profesor
    {
        return $this->model->with('cursos')->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $profesor = $this->model->find($id);
        $profesor?->update($data);

        return $profesor;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->destroy($id);
    }
}
