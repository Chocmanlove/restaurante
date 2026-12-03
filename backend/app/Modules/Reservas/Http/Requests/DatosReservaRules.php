<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Requests;

final class DatosReservaRules
{
    /** @return array<string, mixed> */
    public static function comunes(): array
    {
        return [
            'mesa' => ['nullable', 'string', 'max:60'],
            'adultos' => ['required', 'integer', 'between:1,50'],
            'ninos' => ['sometimes', 'integer', 'between:0,50'],
            'bebes' => ['sometimes', 'integer', 'between:0,10'],
            'zona_preferida' => ['nullable', 'uuid', 'exists:zonas,uuid'],
            'ocasion' => ['nullable', 'in:cumpleanos,aniversario,trabajo'],
            'movilidad_reducida' => ['sometimes', 'boolean'],
            'alergias' => ['nullable', 'string', 'max:255'],
            'comentarios' => ['nullable', 'string', 'max:500'],
        ];
    }
}
