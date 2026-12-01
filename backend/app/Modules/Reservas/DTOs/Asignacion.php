<?php

declare(strict_types=1);

namespace App\Modules\Reservas\DTOs;

final readonly class Asignacion
{
    /** @param list<int> $mesaIds */
    public function __construct(
        public array $mesaIds,
        public ?int $combinacionId,
        public bool $zonaRespetada,
    ) {}
}
