<?php

declare(strict_types=1);

namespace App\Core\Crud;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

final class CrudRepository
{
    /** @return Collection<int, Model> */
    public function listar(RecursoCrud $recurso): Collection
    {
        return $recurso->modelo()::query()->with($recurso->relaciones())->orderBy('id')->get();
    }

    public function buscar(RecursoCrud $recurso, string $uuid): ?Model
    {
        return $recurso->modelo()::query()->with($recurso->relaciones())->where('uuid', $uuid)->first();
    }
}
