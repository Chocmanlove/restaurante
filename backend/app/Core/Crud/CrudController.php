<?php

declare(strict_types=1);

namespace App\Core\Crud;

use App\Core\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

final class CrudController
{
    public function __construct(private readonly CrudService $servicio) {}

    public function listar(Request $request): JsonResponse
    {
        return ApiResponse::exito($this->servicio->listar($this->recurso($request)));
    }

    public function ver(Request $request, string $uuid): JsonResponse
    {
        $recurso = $this->recurso($request);

        return ApiResponse::exito($recurso->mapear($this->servicio->buscar($recurso, $uuid)));
    }

    public function crear(Request $request): JsonResponse
    {
        $recurso = $this->recurso($request);
        $datos = Validator::make($request->all(), $recurso->reglas(null))->validate();
        $modelo = new ($recurso->modelo());

        return ApiResponse::exito($this->servicio->guardar($recurso, $modelo, $datos), 201);
    }

    public function actualizar(Request $request, string $uuid): JsonResponse
    {
        $recurso = $this->recurso($request);
        $modelo = $this->servicio->buscar($recurso, $uuid);
        $datos = Validator::make($request->all(), $recurso->reglas($modelo))->validate();

        return ApiResponse::exito($this->servicio->guardar($recurso, $modelo, $datos));
    }

    public function desactivar(Request $request, string $uuid): JsonResponse
    {
        $this->servicio->desactivar($this->recurso($request), $uuid);

        return ApiResponse::exito(mensaje: 'Desactivado.');
    }

    private function recurso(Request $request): RecursoCrud
    {
        return app($request->route()->defaults['recurso']);
    }
}
