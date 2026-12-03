<?php

declare(strict_types=1);

namespace App\Modules\Carta\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Carta\Http\Requests\ImagenRequest;
use App\Modules\Carta\Services\ImagenService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ImagenController
{
    public function __construct(private readonly ImagenService $imagenes) {}

    public function ver(string $nombre): BinaryFileResponse
    {
        return response()->file($this->imagenes->ruta($nombre), ['Cache-Control' => 'public, max-age=604800']);
    }

    public function delSitio(): JsonResponse
    {
        return ApiResponse::exito($this->imagenes->delSitio());
    }

    public function deUnPlato(ImagenRequest $request, string $uuid): JsonResponse
    {
        return ApiResponse::exito($this->imagenes->cambiarDePlato($uuid, $request->file('imagen')));
    }

    public function deUnaSeccion(ImagenRequest $request, string $clave): JsonResponse
    {
        return ApiResponse::exito($this->imagenes->cambiarDelSitio($clave, $request->file('imagen')));
    }
}
