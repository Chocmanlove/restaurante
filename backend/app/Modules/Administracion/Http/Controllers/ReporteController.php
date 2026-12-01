<?php

declare(strict_types=1);

namespace App\Modules\Administracion\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Administracion\Services\ReporteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ReporteController
{
    public function __construct(private readonly ReporteService $servicio) {}

    public function reservas(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'desde' => ['required', 'date_format:Y-m-d'],
            'hasta' => ['required', 'date_format:Y-m-d', 'after_or_equal:desde'],
        ]);

        return ApiResponse::exito($this->servicio->reservas($datos['desde'], $datos['hasta']));
    }
}
