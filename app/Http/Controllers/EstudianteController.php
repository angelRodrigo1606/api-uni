<?php

namespace App\Http\Controllers;

use App\DTOs\EstudianteDTO;
use App\Http\Requests\Estudiante\StoreEstudianteRequest;
use App\Http\Requests\Estudiante\UpdateEstudianteRequest;
use App\Repositories\Contracts\EstudianteRepositoryInterface;
use Illuminate\Http\JsonResponse;

class EstudianteController extends Controller
{
    public function __construct(
        private readonly EstudianteRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->repository->all());
    }

    public function show(int $id): JsonResponse
    {
        $estudiante = $this->repository->findWithRelations($id);

        if (!$estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        return response()->json($estudiante);
    }

    public function store(StoreEstudianteRequest $request): JsonResponse
    {
        $dto = EstudianteDTO::fromRequest($request);
        $estudiante = $this->repository->create((array) $dto);

        return response()->json($estudiante, 201);
    }

    public function update(UpdateEstudianteRequest $request, int $id): JsonResponse
    {
        $dto = EstudianteDTO::fromRequest($request);
        $estudiante = $this->repository->update($id, (array) $dto);

        if (!$estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        return response()->json($estudiante);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repository->delete($id)) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        return response()->json(null, 204);
    }

    public function cursos(int $id): JsonResponse
    {
        $cursos = $this->repository->cursosDeEstudiante($id);

        return response()->json($cursos);
    }
}
