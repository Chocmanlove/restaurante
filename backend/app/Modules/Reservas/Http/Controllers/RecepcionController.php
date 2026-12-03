<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Reservas\Contracts\ReservaServiceInterface;
use App\Modules\Reservas\DTOs\DatosReserva;
use App\Modules\Reservas\Http\Requests\DatosReservaRules;
use App\Modules\Reservas\Mappers\ReservaMapper;
use App\Modules\Reservas\Models\EstadoReserva;
use App\Modules\Reservas\Services\CambioMesaService;
use App\Modules\Reservas\Services\RecepcionService;
use App\Modules\Reservas\Services\SeleccionMesaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class RecepcionController
{
    public function __construct(
        private readonly RecepcionService $recepcion,
        private readonly ReservaServiceInterface $reservas,
    ) {}

    public function turnos(): JsonResponse
    {
        return ApiResponse::exito($this->recepcion->turnos());
    }

    public function listar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'turno' => ['nullable', 'uuid'],
        ]);

        return ApiResponse::exito($this->recepcion->reservasDelDia($datos['fecha'], $datos['turno'] ?? null));
    }

    public function pedidos(Request $request): JsonResponse
    {
        $datos = $request->validate(['fecha' => ['required', 'date_format:Y-m-d']]);

        return ApiResponse::exito($this->recepcion->pedidosDeCocina($datos['fecha']));
    }

    public function destinos(CambioMesaService $cambios, string $uuid): JsonResponse
    {
        return ApiResponse::exito($cambios->destinos($uuid));
    }

    public function cambiarMesa(Request $request, CambioMesaService $cambios, string $uuid): JsonResponse
    {
        $datos = $request->validate(['destino' => ['required', 'string', 'max:50']]);

        return ApiResponse::exito(ReservaMapper::aRespuesta($cambios->cambiar($uuid, $datos['destino'])));
    }

    public function mapa(Request $request, SeleccionMesaService $seleccion): JsonResponse
    {
        $datos = $request->validate([
            'personas' => ['required', 'integer', 'between:1,50'],
            'fuera_de_horario' => ['sometimes', 'boolean'],
        ]);
        $turno = $seleccion->turnoActual((bool) ($datos['fuera_de_horario'] ?? false));

        return ApiResponse::exito($seleccion->mapa(now()->toDateString(), $turno->id, (int) $datos['personas'], false));
    }

    public function plano(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'turno' => ['required', 'uuid'],
        ]);

        return ApiResponse::exito($this->recepcion->plano($datos['fecha'], $datos['turno']));
    }

    public function registrar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre_contacto' => ['required', 'string', 'max:100'],
            'celular_contacto' => ['nullable', 'string', 'max:20'],
            'fuera_de_horario' => ['sometimes', 'boolean'],
            ...DatosReservaRules::comunes(),
        ]);
        [$reserva] = $this->reservas->registrarSinReserva(
            $datos['nombre_contacto'],
            $datos['celular_contacto'] ?? null,
            DatosReserva::desde($datos),
            (bool) ($datos['fuera_de_horario'] ?? false),
        );

        return ApiResponse::exito(ReservaMapper::aRespuesta($reserva), 201);
    }

    public function cambiarEstado(Request $request, string $uuid): JsonResponse
    {
        $datos = $request->validate(['estado' => ['required', Rule::enum(EstadoReserva::class)]]);
        $reserva = $this->reservas->cambiarEstado($uuid, EstadoReserva::from($datos['estado']));

        return ApiResponse::exito(ReservaMapper::aRespuesta($reserva));
    }
}
