<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Mappers;

use App\Modules\Autenticacion\Models\Usuario;

final class UsuarioMapper
{
    /** @return array<string, string> */
    public static function aRespuesta(Usuario $usuario): array
    {
        return [
            'uuid' => $usuario->uuid,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'celular' => $usuario->celular,
            'rol' => $usuario->rol->value,
        ];
    }
}
