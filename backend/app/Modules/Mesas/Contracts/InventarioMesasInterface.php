<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Contracts;

use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Mesas\Models\Mesa;
use Illuminate\Support\Collection;

interface InventarioMesasInterface
{
    /** @return list<MesaDisponible> */
    public function mesasActivas(): array;

    /** @return list<UnionMesas> */
    public function unionesActivas(): array;

    /** @return Collection<int, Mesa> mesas activas con su zona */
    public function plano(): Collection;

    public function cambiarAveria(string $uuid, ?string $motivo): ?Mesa;

    public function idZona(?string $uuid): ?int;
}
