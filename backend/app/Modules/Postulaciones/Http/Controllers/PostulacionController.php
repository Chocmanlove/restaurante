<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Postulaciones\Http\Requests\PostulacionRequest;
use App\Modules\Postulaciones\Mappers\PostulacionMapper;
use App\Modules\Postulaciones\Services\PostulacionService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class PostulacionController
{
    public function __construct(private readonly PostulacionService $servicio) {}

    public function crear(PostulacionRequest $request): JsonResponse
    {
        $this->servicio->registrar(
            $request->safe()->only(['nombre', 'apellido', 'telefono', 'mensaje']),
            $request->file('cv'),
        );

        return ApiResponse::exito(estadoHttp: 201, mensaje: 'Recibimos tu postulación.');
    }

    public function listar(): JsonResponse
    {
        return ApiResponse::exito($this->servicio->recientes()->map(PostulacionMapper::aRespuesta(...))->values());
    }

    public function descargar(string $uuid): StreamedResponse
    {
        $cv = $this->servicio->cv($uuid);

        return response()->streamDownload(function () use ($cv): void {
            echo $cv['contenido'];
        }, $cv['nombre'], ['Content-Type' => 'application/octet-stream']);
    }

    public function eliminar(string $uuid): JsonResponse
    {
        $this->servicio->eliminar($uuid);

        return ApiResponse::exito(mensaje: 'Postulación eliminada.');
    }
}
