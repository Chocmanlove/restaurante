<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CrearReservaRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            ...DatosReservaRules::comunes(),
        ];
    }
}
