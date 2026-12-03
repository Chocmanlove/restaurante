<?php

declare(strict_types=1);

namespace App\Modules\Carta\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Carta\Http\Requests\DatosLocalRequest;
use App\Modules\Carta\Mappers\DatosLocalMapper;
use App\Modules\Carta\Repositories\DatosLocalRepository;
use Illuminate\Http\JsonResponse;

final class DatosLocalController
{
    public function __construct(private readonly DatosLocalRepository $local) {}

    public function ver(): JsonResponse
    {
        return ApiResponse::exito(DatosLocalMapper::aRespuesta($this->local->actual()));
    }

    public function actualizar(DatosLocalRequest $request): JsonResponse
    {
        return ApiResponse::exito(DatosLocalMapper::aRespuesta($this->local->guardar($request->validated())));
    }
}
