<?php

namespace App\Http\Controllers;

use App\DTOs\InscripcionDTO;
use App\Http\Requests\Inscripcion\StoreInscripcionRequest;
use App\Repositories\Contracts\InscripcionRepositoryInterface;
use Illuminate\Http\JsonResponse;

class InscripcionController extends Controller
{
    public function __construct(
        private readonly InscripcionRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->repository->all());
    }

    public function show(int $estudianteId, int $cursoId): JsonResponse
    {
        $inscripcion = $this->repository->find($estudianteId, $cursoId);

        if (!$inscripcion) {
            return response()->json(['message' => 'Inscripción no encontrada'], 404);
        }

        return response()->json($inscripcion);
    }

    public function store(StoreInscripcionRequest $request): JsonResponse
    {
        $dto = InscripcionDTO::fromRequest($request);

        if ($this->repository->find($dto->estudiante_id, $dto->curso_id)) {
            return response()->json(['message' => 'El estudiante ya está inscrito en este curso'], 409);
        }

        $inscripcion = $this->repository->create((array) $dto);

        return response()->json($inscripcion, 201);
    }

    public function destroy(int $estudianteId, int $cursoId): JsonResponse
    {
        if (!$this->repository->delete($estudianteId, $cursoId)) {
            return response()->json(['message' => 'Inscripción no encontrada'], 404);
        }

        return response()->json(null, 204);
    }
}
