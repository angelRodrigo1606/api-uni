<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class EstudianteDTO
{
    public function __construct(
        public readonly string $nombre,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            nombre: $request->string('nombre'),
        );
    }
}
