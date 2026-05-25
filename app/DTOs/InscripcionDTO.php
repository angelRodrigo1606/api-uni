<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class InscripcionDTO
{
    public function __construct(
        public readonly int $estudiante_id,
        public readonly int $curso_id,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            estudiante_id: $request->integer('estudiante_id'),
            curso_id: $request->integer('curso_id'),
        );
    }
}
