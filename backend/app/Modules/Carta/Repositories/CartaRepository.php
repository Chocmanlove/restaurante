<?php

declare(strict_types=1);

namespace App\Modules\Carta\Repositories;

use App\Modules\Carta\Contracts\PlatosPedibles;
use App\Modules\Carta\DTOs\PlatoPedible;
use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\ImagenSitio;
use App\Modules\Carta\Models\Plato;
use Illuminate\Database\Eloquent\Collection;

class CartaRepository implements PlatosPedibles
{
    /** @return Collection<int, CategoriaPlato> */
    public function publicada(): Collection
    {
        return CategoriaPlato::query()
            ->where('activa', true)
            ->with(['platos' => fn ($platos) => $platos->where('disponible', true)->orderBy('id')])
            ->orderBy('orden')
            ->get();
    }

    public function plato(string $uuid): ?Plato
    {
        return Plato::query()->where('uuid', $uuid)->first();
    }

    /** @return Collection<int, ImagenSitio> */
    public function imagenesSitio(): Collection
    {
        return ImagenSitio::query()->orderBy('id')->get();
    }

    public function imagenSitio(string $clave): ?ImagenSitio
    {
        return ImagenSitio::query()->where('clave', $clave)->first();
    }

    public function porUuid(array $uuids): array
    {
        return Plato::query()
            ->whereIn('uuid', $uuids)
            ->where('disponible', true)
            ->where('precio', '>', 0)
            ->whereHas('categoria', fn ($categoria) => $categoria->where('activa', true))
            ->get()
            ->mapWithKeys(fn (Plato $p) => [$p->uuid => new PlatoPedible($p->id, $p->uuid, $p->nombre, $p->precio)])
            ->all();
    }
}
