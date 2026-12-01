<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Mesas\Services\ZonaService;
use Illuminate\Http\JsonResponse;

final class ZonaController
{
    public function __construct(private readonly ZonaService $servicio) {}

    public function listar(): JsonResponse
    {
        return ApiResponse::exito($this->servicio->activas());
    }
}
