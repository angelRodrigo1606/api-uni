<?php

namespace App\Http\Controllers;

use App\DTOs\CursoDTO;
use App\Http\Requests\Curso\StoreCursoRequest;
use App\Http\Requests\Curso\UpdateCursoRequest;
use App\Repositories\Contracts\CursoRepositoryInterface;
use Illuminate\Http\JsonResponse;

class CursoController extends Controller
{
    public function __construct(
        private readonly CursoRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->repository->all());
    }

    public function show(int $id): JsonResponse
    {
        $curso = $this->repository->findWithRelations($id);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        return response()->json($curso);
    }

    public function store(StoreCursoRequest $request): JsonResponse
    {
        $dto = CursoDTO::fromRequest($request);
        $curso = $this->repository->create((array) $dto);

        return response()->json($curso, 201);
    }

    public function update(UpdateCursoRequest $request, int $id): JsonResponse
    {
        $dto = CursoDTO::fromRequest($request);
        $curso = $this->repository->update($id, (array) $dto);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        return response()->json($curso);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repository->delete($id)) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        return response()->json(null, 204);
    }

    public function estudiantes(int $id): JsonResponse
    {
        return response()->json($this->repository->estudiantesDelCurso($id));
    }
}
