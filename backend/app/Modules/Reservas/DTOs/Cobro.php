<?php

declare(strict_types=1);

namespace App\Modules\Reservas\DTOs;

final readonly class Cobro
{
    /**
     * @param  array<string, mixed>  $campos  columnas de pago de la reserva
     * @param  list<array<string, mixed>>  $lineas  platos pedidos
     */
    public function __construct(
        public array $campos,
        public array $lineas,
    ) {}
}
