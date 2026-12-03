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
            // Sin platos se cobra un monto fijo por persona.
            'platos' => ['sometimes', 'array', 'max:30'],
            'platos.*.uuid' => ['required', 'uuid', 'distinct'],
            'platos.*.cantidad' => ['required', 'integer', 'between:1,20'],
            'acepta_politicas' => ['accepted'],
            'pago' => ['required', 'array'],
            'pago.metodo' => ['required', 'in:tarjeta,yape'],
            'pago.digitos' => ['required', 'digits:4'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'acepta_politicas.accepted' => 'Debe aceptar las políticas de reserva y privacidad.',
            'pago.required' => 'Complete el pago del adelanto.',
            'pago.digitos.digits' => 'Ingrese los últimos 4 dígitos.',
        ];
    }
}
