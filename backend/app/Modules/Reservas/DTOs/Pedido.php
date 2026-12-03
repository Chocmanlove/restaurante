<?php

declare(strict_types=1);

namespace App\Modules\Reservas\DTOs;

final readonly class Pedido
{
    /** @param array<string, int> $cantidades indexadas por uuid del plato */
    public function __construct(
        public array $cantidades,
        public string $metodoPago,
        public string $digitos,
    ) {}

    /** @param array<string, mixed> $datos */
    public static function desde(array $datos): self
    {
        return new self(
            cantidades: array_map(intval(...), array_column($datos['platos'] ?? [], 'cantidad', 'uuid')),
            metodoPago: $datos['pago']['metodo'],
            digitos: $datos['pago']['digitos'],
        );
    }
}
