<?php

declare(strict_types=1);

namespace App\Modules\Carta\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Carta\Services\CartaService;
use Illuminate\Http\JsonResponse;

final class CartaController
{
    public function __construct(private readonly CartaService $servicio) {}

    public function ver(): JsonResponse
    {
        return ApiResponse::exito($this->servicio->publicada());
    }
}
