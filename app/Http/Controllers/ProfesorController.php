<?php

namespace App\Http\Controllers;

use App\DTOs\ProfesorDTO;
use App\Http\Requests\Profesor\StoreProfesorRequest;
use App\Http\Requests\Profesor\UpdateProfesorRequest;
use App\Repositories\Contracts\ProfesorRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ProfesorController extends Controller
{
    public function __construct(
        private readonly ProfesorRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->repository->all());
    }

    public function show(int $id): JsonResponse
    {
        $profesor = $this->repository->findWithCursos($id);

        if (!$profesor) {
            return response()->json(['message' => 'Profesor no encontrado'], 404);
        }

        return response()->json($profesor);
    }

    public function store(StoreProfesorRequest $request): JsonResponse
    {
        $dto = ProfesorDTO::fromRequest($request);
        $profesor = $this->repository->create((array) $dto);

        return response()->json($profesor, 201);
    }

    public function update(UpdateProfesorRequest $request, int $id): JsonResponse
    {
        $dto = ProfesorDTO::fromRequest($request);
        $profesor = $this->repository->update($id, (array) $dto);

        if (!$profesor) {
            return response()->json(['message' => 'Profesor no encontrado'], 404);
        }

        return response()->json($profesor);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repository->delete($id)) {
            return response()->json(['message' => 'Profesor no encontrado'], 404);
        }

        return response()->json(null, 204);
    }
}
