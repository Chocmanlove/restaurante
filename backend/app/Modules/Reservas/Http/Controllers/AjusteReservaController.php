<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Reservas\Repositories\AjusteReservaRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AjusteReservaController
{
    public function __construct(private readonly AjusteReservaRepository $ajustes) {}

    public function ver(): JsonResponse
    {
        return ApiResponse::exito(['adelanto_por_persona' => $this->ajustes->adelantoPorPersona()]);
    }

    public function actualizar(Request $request): JsonResponse
    {
        $datos = $request->validate(['adelanto_por_persona' => ['required', 'numeric', 'between:1,500']]);
        $this->ajustes->cambiarAdelantoPorPersona((float) $datos['adelanto_por_persona']);

        return $this->ver();
    }
}
