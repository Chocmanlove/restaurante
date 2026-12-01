<?php

declare(strict_types=1);

namespace App\Modules\Mesas\DTOs;

final readonly class UnionMesas
{
    /** @param list<int> $mesaIds */
    public function __construct(
        public int $id,
        public int $capacidad,
        public array $mesaIds,
    ) {}
}
