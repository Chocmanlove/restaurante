<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Repositories;

use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Mesas\Models\Combinacion;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Mesas\Models\Zona;
use Illuminate\Support\Collection;

final class InventarioMesasRepository implements InventarioMesasInterface
{
    public function mesasActivas(): array
    {
        return $this->plano()
            ->whereNull('motivo_averia')
            ->map(fn (Mesa $mesa) => new MesaDisponible($mesa->id, $mesa->sillas, $mesa->zona_id))
            ->values()
            ->all();
    }

    public function unionesActivas(): array
    {
        return Combinacion::query()->where('activa', true)->with('mesas')->get()
            ->map(fn (Combinacion $union) => new UnionMesas(
                $union->id,
                $union->capacidad,
                $union->mesas->pluck('id')->all(),
            ))
            ->all();
    }

    public function plano(): Collection
    {
        return Mesa::query()
            ->where('activa', true)
            ->whereHas('zona', fn ($zona) => $zona->where('activa', true))
            ->with('zona')
            ->orderBy('id')
            ->get()
            ->toBase();
    }

    public function cambiarAveria(string $uuid, ?string $motivo): ?Mesa
    {
        $mesa = Mesa::query()->with('zona')->where('uuid', $uuid)->where('activa', true)->first();
        $mesa?->forceFill(['motivo_averia' => $motivo])->save();

        return $mesa;
    }

    public function idZona(?string $uuid): ?int
    {
        return $uuid === null ? null : Zona::query()->where('uuid', $uuid)->where('activa', true)->value('id');
    }
}
