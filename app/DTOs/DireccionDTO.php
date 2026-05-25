<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class DireccionDTO
{
    public function __construct(
        public readonly int $estudiante_id,
        public readonly ?string $ciudad,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            estudiante_id: $request->integer('estudiante_id'),
            ciudad: $request->string('ciudad') ?: null,
        );
    }
}
