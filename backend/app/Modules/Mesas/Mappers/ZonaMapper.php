<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Mappers;

use App\Modules\Mesas\Models\Zona;

final class ZonaMapper
{
    /** @return array<string, mixed> */
    public static function aRespuesta(Zona $zona): array
    {
        return ['uuid' => $zona->uuid, 'nombre' => $zona->nombre, 'activa' => $zona->activa];
    }
}
