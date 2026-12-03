<?php

declare(strict_types=1);

namespace App\Modules\Carta\Mappers;

use App\Modules\Carta\Models\DatosLocal;

final class DatosLocalMapper
{
    /** @return array<string, ?string> */
    public static function aRespuesta(?DatosLocal $local): array
    {
        return [
            'direccion' => $local?->direccion,
            'telefono' => $local?->telefono,
            'ubicacion_mapa' => $local?->ubicacion_mapa,
        ];
    }
}
