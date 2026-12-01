<?php

declare(strict_types=1);

namespace App\Core\Errors;

use App\Core\Responses\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ExceptionRenderer
{
    private const HTTP = [
        401 => ['NO_AUTENTICADO', 'Inicia sesión para continuar.'],
        403 => ['SIN_PERMISO', 'No tienes permiso para realizar esta acción.'],
        404 => ['NO_ENCONTRADO', 'No se encontró lo que buscas.'],
        405 => ['METODO_NO_PERMITIDO', 'Método no permitido.'],
        419 => ['SESION_EXPIRADA', 'Tu sesión expiró. Vuelve a intentarlo.'],
        429 => ['DEMASIADAS_SOLICITUDES', 'Demasiados intentos. Espera un momento.'],
    ];

    public static function render(Throwable $e): ?JsonResponse
    {
        return match (true) {
            $e instanceof ErrorDominio => self::dominio($e),
            $e instanceof ValidationException => ApiResponse::error(
                'DATOS_INVALIDOS',
                'Revisa los datos ingresados.',
                422,
                $e->errors(),
            ),
            $e instanceof AuthenticationException => self::http(401),
            $e instanceof HttpExceptionInterface => self::http($e->getStatusCode()),
            config('app.debug') === true => null,
            default => ApiResponse::error('ERROR_SERVIDOR', 'Ocurrió un error inesperado.', 500),
        };
    }

    private static function dominio(ErrorDominio $e): JsonResponse
    {
        $estado = match ($e->error->categoria()) {
            Categoria::Invalido => 422,
            Categoria::NoAutenticado => 401,
            Categoria::Prohibido => 403,
            Categoria::NoEncontrado => 404,
            Categoria::Conflicto => 409,
        };

        return ApiResponse::error($e->error->codigo(), $e->getMessage(), $estado);
    }

    private static function http(int $estado): JsonResponse
    {
        [$codigo, $mensaje] = self::HTTP[$estado] ?? ['ERROR_SERVIDOR', 'Ocurrió un error inesperado.'];

        return ApiResponse::error($codigo, $mensaje, $estado);
    }
}
