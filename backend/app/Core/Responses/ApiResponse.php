<?php

declare(strict_types=1);

namespace App\Core\Responses;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    public static function exito(mixed $datos = null, int $estadoHttp = 200, ?string $mensaje = null): JsonResponse
    {
        return new JsonResponse(['estado' => 'exito', 'datos' => $datos, 'mensaje' => $mensaje], $estadoHttp);
    }

    /** @param array<string, list<string>> $errores */
    public static function error(string $codigo, string $mensaje, int $estadoHttp, array $errores = []): JsonResponse
    {
        return new JsonResponse([
            'estado' => 'error',
            'codigo' => $codigo,
            'mensaje' => $mensaje,
            'errores' => (object) $errores,
        ], $estadoHttp);
    }
}
