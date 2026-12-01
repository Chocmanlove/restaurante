<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class PostulacionRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60'],
            'apellido' => ['required', 'string', 'max:60'],
            'telefono' => ['required', 'string', 'regex:/^[0-9+ ]{6,20}$/'],
            'mensaje' => ['required', 'string', 'max:1000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }
}
