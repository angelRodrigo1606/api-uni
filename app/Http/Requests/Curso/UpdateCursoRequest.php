<?php

namespace App\Http\Requests\Curso;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCursoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'     => ['required', 'string', 'max:100'],
            'profesor_id' => ['nullable', 'integer', 'exists:profesores,profesor_id'],
        ];
    }
}
