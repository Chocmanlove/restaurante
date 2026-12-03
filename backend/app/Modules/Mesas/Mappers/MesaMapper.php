<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Mappers;

use App\Modules\Mesas\Models\Mesa;

final class MesaMapper
{
    /** @return array<string, mixed> */
    public static function aRespuesta(Mesa $mesa): array
    {
        return [
            'uuid' => $mesa->uuid,
            'numero' => $mesa->numero,
            'sillas' => $mesa->sillas,
            'posicion_x' => $mesa->posicion_x,
            'posicion_y' => $mesa->posicion_y,
            'activa' => $mesa->activa,
            'motivo_averia' => $mesa->motivo_averia,
            'zona' => ZonaMapper::aRespuesta($mesa->zona),
        ];
    }
}
