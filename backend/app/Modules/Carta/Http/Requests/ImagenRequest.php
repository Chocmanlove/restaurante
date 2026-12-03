<?php

declare(strict_types=1);

namespace App\Modules\Carta\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ImagenRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['imagen' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe pesar más de 2 MB.',
        ];
    }
}
