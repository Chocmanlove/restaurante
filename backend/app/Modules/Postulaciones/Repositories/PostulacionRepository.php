<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Repositories;

use App\Modules\Postulaciones\Models\Postulacion;
use Illuminate\Database\Eloquent\Collection;

class PostulacionRepository
{
    /** @param array<string, string> $datos */
    public function crear(array $datos): Postulacion
    {
        return Postulacion::query()->create($datos);
    }

    /** @return Collection<int, Postulacion> */
    public function recientes(): Collection
    {
        return Postulacion::query()->orderByDesc('id')->limit(200)->get();
    }

    public function buscar(string $uuid): ?Postulacion
    {
        return Postulacion::query()->where('uuid', $uuid)->first();
    }

    public function eliminar(Postulacion $postulacion): void
    {
        $postulacion->delete();
    }
}
