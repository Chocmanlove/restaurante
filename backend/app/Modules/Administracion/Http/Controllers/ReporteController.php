<?php

declare(strict_types=1);

namespace App\Modules\Administracion\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Administracion\Services\PanelService;
use App\Modules\Administracion\Services\ReporteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ReporteController
{
    public function __construct(private readonly ReporteService $servicio) {}

    public function panel(Request $request, PanelService $panel): JsonResponse
    {
        $datos = $this->periodo($request);

        return ApiResponse::exito($panel->indicadores($datos['desde'], $datos['hasta']));
    }

    public function adelantos(Request $request): JsonResponse
    {
        $datos = $this->periodo($request);

        return ApiResponse::exito($this->servicio->adelantos($datos['desde'], $datos['hasta']));
    }

    public function reservas(Request $request): JsonResponse
    {
        $datos = $this->periodo($request);

        return ApiResponse::exito($this->servicio->reservas($datos['desde'], $datos['hasta']));
    }

    /** @return array{desde: string, hasta: string} */
    private function periodo(Request $request): array
    {
        return $request->validate([
            'desde' => ['required', 'date_format:Y-m-d'],
            'hasta' => ['required', 'date_format:Y-m-d', 'after_or_equal:desde', 'before_or_equal:'.$request->date('desde')?->addYear()->toDateString()],
        ]);
    }
}
