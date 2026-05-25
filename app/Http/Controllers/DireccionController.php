<?php

namespace App\Http\Controllers;

use App\DTOs\DireccionDTO;
use App\Http\Requests\Direccion\StoreDireccionRequest;
use App\Http\Requests\Direccion\UpdateDireccionRequest;
use App\Repositories\Contracts\DireccionRepositoryInterface;
use Illuminate\Http\JsonResponse;

class DireccionController extends Controller
{
    public function __construct(
        private readonly DireccionRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->repository->all());
    }

    public function show(int $id): JsonResponse
    {
        $direccion = $this->repository->find($id);

        if (!$direccion) {
            return response()->json(['message' => 'Dirección no encontrada'], 404);
        }

        return response()->json($direccion);
    }

    public function store(StoreDireccionRequest $request): JsonResponse
    {
        $dto = DireccionDTO::fromRequest($request);
        $direccion = $this->repository->create((array) $dto);

        return response()->json($direccion, 201);
    }

    public function update(UpdateDireccionRequest $request, int $id): JsonResponse
    {
        $dto = DireccionDTO::fromRequest($request);
        $direccion = $this->repository->update($id, array_filter((array) $dto, fn($v) => $v !== null));

        if (!$direccion) {
            return response()->json(['message' => 'Dirección no encontrada'], 404);
        }

        return response()->json($direccion);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repository->delete($id)) {
            return response()->json(['message' => 'Dirección no encontrada'], 404);
        }

        return response()->json(null, 204);
    }
}
