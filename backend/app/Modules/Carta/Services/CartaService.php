<?php

declare(strict_types=1);

namespace App\Modules\Carta\Services;

use App\Modules\Carta\Mappers\CartaMapper;
use App\Modules\Carta\Repositories\CartaRepository;

final class CartaService
{
    public function __construct(private readonly CartaRepository $carta) {}

    /** @return list<array<string, mixed>> */
    public function publicada(): array
    {
        return $this->carta->publicada()->map(CartaMapper::categoriaConPlatos(...))->values()->all();
    }
}
