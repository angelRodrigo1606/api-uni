<?php

namespace App\Repositories;

use App\Models\Direccion;
use App\Repositories\Contracts\DireccionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DireccionRepository implements DireccionRepositoryInterface
{
    public function __construct(private readonly Direccion $model) {}

    public function all(): Collection
    {
        return $this->model->with('estudiante')->get();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function findByEstudiante(int $estudianteId): ?Direccion
    {
        return $this->model->where('estudiante_id', $estudianteId)->first();
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $direccion = $this->model->find($id);
        $direccion?->update($data);

        return $direccion;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->destroy($id);
    }
}
