<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Services;

use App\Modules\Mesas\Mappers\ZonaMapper;
use App\Modules\Mesas\Repositories\ZonaRepository;

final class ZonaService
{
    public function __construct(private readonly ZonaRepository $zonas) {}

    /** @return list<array<string, mixed>> */
    public function activas(): array
    {
        return $this->zonas->activas()->map(ZonaMapper::aRespuesta(...))->values()->all();
    }
}
