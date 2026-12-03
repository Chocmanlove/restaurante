<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Reservas\Contracts\ReservaServiceInterface;
use App\Modules\Reservas\DTOs\DatosReserva;
use App\Modules\Reservas\DTOs\Pedido;
use App\Modules\Reservas\Http\Requests\CrearReservaRequest;
use App\Modules\Reservas\Mappers\ReservaMapper;
use App\Modules\Reservas\Services\DisponibilidadService;
use App\Modules\Reservas\Services\SeleccionMesaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ReservaController
{
    public function __construct(private readonly ReservaServiceInterface $servicio) {}

    public function disponibilidad(Request $request, DisponibilidadService $disponibilidad): JsonResponse
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'personas' => ['required', 'integer', 'between:1,'.config('reservas.maximo_personas')],
            'zona' => ['nullable', 'uuid'],
        ]);

        return ApiResponse::exito(
            $disponibilidad->consultar($datos['fecha'], (int) $datos['personas'], $datos['zona'] ?? null),
        );
    }

    public function mapa(Request $request, SeleccionMesaService $seleccion): JsonResponse
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'personas' => ['required', 'integer', 'between:1,'.config('reservas.maximo_personas')],
        ]);
        $turno = $seleccion->turnoDeHora($datos['hora']);

        return ApiResponse::exito($seleccion->mapa($datos['fecha'], $turno->id, (int) $datos['personas'], true));
    }

    public function listar(Request $request): JsonResponse
    {
        return ApiResponse::exito(
            $this->servicio->delUsuario($request->user())->map(ReservaMapper::aRespuesta(...))->values(),
        );
    }

    public function ver(Request $request, string $uuid): JsonResponse
    {
        return ApiResponse::exito(ReservaMapper::aRespuesta($this->servicio->buscar($uuid, $request->user())));
    }

    public function crear(CrearReservaRequest $request): JsonResponse
    {
        $datos = $request->validated();
        [$reserva, $zonaRespetada] = $this->servicio->reservar(
            $request->user(),
            $datos['fecha'],
            $datos['hora'],
            DatosReserva::desde($datos),
            Pedido::desde($datos),
        );

        return ApiResponse::exito(
            [...ReservaMapper::aRespuesta($reserva), 'zona_respetada' => $zonaRespetada],
            201,
        );
    }

    public function cancelar(Request $request, string $uuid): JsonResponse
    {
        return ApiResponse::exito(ReservaMapper::aRespuesta($this->servicio->cancelar($request->user(), $uuid)));
    }
}
