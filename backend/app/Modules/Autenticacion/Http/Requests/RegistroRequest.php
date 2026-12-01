<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RegistroRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:150', 'unique:usuarios,correo'],
            'celular' => ['required', 'string', 'regex:/^[0-9+ ]{6,20}$/'],
            'contrasena' => ['required', 'string', 'min:8', 'max:72'],
            'contrasena_confirmation' => ['required', 'same:contrasena'],
        ];
    }
}
