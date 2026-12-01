<?php

declare(strict_types=1);

namespace App\Modules\Mesas\DTOs;

final readonly class MesaDisponible
{
    public function __construct(
        public int $id,
        public int $sillas,
        public int $zonaId,
    ) {}
}
