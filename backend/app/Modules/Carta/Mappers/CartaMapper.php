<?php

declare(strict_types=1);

namespace App\Modules\Carta\Mappers;

use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\Plato;

final class CartaMapper
{
    /** @return array<string, mixed> */
    public static function categoria(CategoriaPlato $categoria): array
    {
        return [
            'uuid' => $categoria->uuid,
            'nombre' => $categoria->nombre,
            'orden' => $categoria->orden,
            'activa' => $categoria->activa,
        ];
    }

    /** @return array<string, mixed> */
    public static function plato(Plato $plato): array
    {
        return [
            'uuid' => $plato->uuid,
            'nombre' => $plato->nombre,
            'descripcion' => $plato->descripcion,
            'precio' => $plato->precio,
            'imagen' => $plato->imagen,
            'disponible' => $plato->disponible,
        ];
    }

    /** @return array<string, mixed> */
    public static function categoriaConPlatos(CategoriaPlato $categoria): array
    {
        return [
            ...self::categoria($categoria),
            'platos' => $categoria->platos->map(self::plato(...))->values()->all(),
        ];
    }
}
