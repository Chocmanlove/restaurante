<?php

declare(strict_types=1);

namespace App\Modules\Carta\Repositories;

use App\Modules\Carta\Models\DatosLocal;

final class DatosLocalRepository
{
    public function actual(): ?DatosLocal
    {
        return DatosLocal::query()->first();
    }

    /** @param array<string, ?string> $datos */
    public function guardar(array $datos): DatosLocal
    {
        $local = $this->actual() ?? new DatosLocal;
        $local->forceFill($datos)->save();

        return $local;
    }
}
