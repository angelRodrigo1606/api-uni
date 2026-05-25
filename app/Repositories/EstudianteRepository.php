<?php

namespace App\Repositories;

use App\Models\Estudiante;
use App\Repositories\Contracts\EstudianteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EstudianteRepository implements EstudianteRepositoryInterface
{
    public function __construct(private readonly Estudiante $model) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function findWithRelations(int $id): ?Estudiante
    {
        return $this->model->with(['direccion', 'cursos'])->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $estudiante = $this->model->find($id);
        $estudiante?->update($data);

        return $estudiante;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->destroy($id);
    }

    public function cursosDeEstudiante(int $id): Collection
    {
        return $this->model->find($id)?->cursos ?? Collection::make();
    }
}
