<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Mappers;

use App\Modules\Postulaciones\Models\Postulacion;

final class PostulacionMapper
{
    /** @return array<string, string> */
    public static function aRespuesta(Postulacion $postulacion): array
    {
        return [
            'uuid' => $postulacion->uuid,
            'nombre' => $postulacion->nombre,
            'apellido' => $postulacion->apellido,
            'telefono' => $postulacion->telefono,
            'mensaje' => $postulacion->mensaje,
            'recibida_en' => $postulacion->creado_en->toIso8601String(),
        ];
    }
}
