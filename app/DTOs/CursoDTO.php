<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class CursoDTO
{
    public function __construct(
        public readonly string $titulo,
        public readonly ?int $profesor_id,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            titulo: $request->string('titulo'),
            profesor_id: $request->integer('profesor_id') ?: null,
        );
    }
}
