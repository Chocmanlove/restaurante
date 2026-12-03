<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Core\Errors\ErrorDominio;
use App\Modules\Carta\Contracts\PlatosPedibles;
use App\Modules\Reservas\DTOs\Cobro;
use App\Modules\Reservas\DTOs\Pedido;
use App\Modules\Reservas\Errors\ErrorReserva;
use App\Modules\Reservas\Models\EstadoPago;
use App\Modules\Reservas\Repositories\AjusteReservaRepository;

/** Simula el adelanto: no mueve dinero. Los dígitos 0000 fuerzan un rechazo. */
final class CobroSimulado
{
    private const DIGITOS_RECHAZADOS = '0000';

    public function __construct(
        private readonly PlatosPedibles $platos,
        private readonly AjusteReservaRepository $ajustes,
    ) {}

    /** Con platos se adelanta un porcentaje; sin platos, un monto por persona con asiento. */
    public function cobrar(Pedido $pedido, int $personas): Cobro
    {
        $lineas = $this->lineas($pedido);

        if ($pedido->digitos === self::DIGITOS_RECHAZADOS) {
            throw new ErrorDominio(ErrorReserva::PagoRechazado);
        }

        // En céntimos para no arrastrar errores de decimales.
        $total = array_sum(array_map(fn (array $l) => (int) round($l['precio_unitario'] * 100) * $l['cantidad'], $lineas));
        $adelanto = $lineas === []
            ? (int) round($this->ajustes->adelantoPorPersona() * 100) * $personas
            : (int) ceil($total * config('reservas.porcentaje_adelanto') / 100);

        return new Cobro([
            'total' => $lineas === [] ? null : $total / 100,
            'adelanto' => $adelanto / 100,
            'metodo_pago' => $pedido->metodoPago,
            'estado_pago' => EstadoPago::Pagado,
            'pagado_en' => now(),
        ], $lineas);
    }

    /** @return list<array{plato_id: int, nombre: string, cantidad: int, precio_unitario: float}> */
    private function lineas(Pedido $pedido): array
    {
        $platos = $this->platos->porUuid(array_keys($pedido->cantidades));
        $lineas = [];

        foreach ($pedido->cantidades as $uuid => $cantidad) {
            $plato = $platos[$uuid] ?? throw new ErrorDominio(ErrorReserva::PlatoNoDisponible);
            $lineas[] = ['plato_id' => $plato->id, 'nombre' => $plato->nombre, 'cantidad' => $cantidad, 'precio_unitario' => $plato->precio];
        }

        return $lineas;
    }
}
