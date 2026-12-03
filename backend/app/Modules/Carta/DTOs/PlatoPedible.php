<?php

declare(strict_types=1);

namespace App\Modules\Carta\DTOs;

final readonly class PlatoPedible
{
    public function __construct(
        public int $id,
        public string $uuid,
        public string $nombre,
        public float $precio,
    ) {}
}
