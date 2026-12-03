<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Reservas\Services\AveriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AveriaController
{
    public function __construct(private readonly AveriaService $averias) {}

    public function listar(): JsonResponse
    {
        return ApiResponse::exito($this->averias->mesas());
    }

    public function cambiar(Request $request, string $uuid): JsonResponse
    {
        $datos = $request->validate(['motivo' => ['present', 'nullable', 'string', 'max:150']]);

        return ApiResponse::exito($this->averias->cambiar($uuid, $datos['motivo']));
    }
}
