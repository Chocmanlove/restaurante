<?php

declare(strict_types=1);

namespace App\Modules\Carta\Repositories;

use App\Modules\Carta\Models\CategoriaPlato;
use Illuminate\Database\Eloquent\Collection;

class CartaRepository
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
}
