<?php

declare(strict_types=1);

namespace App\Modules\Carta\Contracts;

use App\Modules\Carta\DTOs\PlatoPedible;

interface PlatosPedibles
{
    /**
     * Solo devuelve los platos disponibles y con precio.
     *
     * @param  list<string>  $uuids
     * @return array<string, PlatoPedible> indexados por uuid
     */
    public function porUuid(array $uuids): array;
}
