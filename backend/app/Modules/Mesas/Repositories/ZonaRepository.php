<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Repositories;

use App\Modules\Mesas\Models\Zona;
use Illuminate\Database\Eloquent\Collection;

class ZonaRepository
{
    /** @return Collection<int, Zona> */
    public function activas(): Collection
    {
        return Zona::query()->where('activa', true)->orderBy('id')->get();
    }
}
