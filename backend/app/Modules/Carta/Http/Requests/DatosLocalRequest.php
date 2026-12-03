<?php

declare(strict_types=1);

namespace App\Modules\Carta\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DatosLocalRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'direccion' => ['present', 'nullable', 'string', 'max:200'],
            'telefono' => ['present', 'nullable', 'string', 'max:20', 'regex:/^[0-9+() -]{6,20}$/'],
            // Texto o coordenadas, no un enlace: la web arma el mapa de Google con esto.
            'ubicacion_mapa' => ['present', 'nullable', 'string', 'max:200', 'not_regex:/(:\/\/|<)/'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'telefono.regex' => 'Escribe un teléfono válido.',
            'ubicacion_mapa.not_regex' => 'Escribe la dirección o las coordenadas, no un enlace.',
        ];
    }
}
