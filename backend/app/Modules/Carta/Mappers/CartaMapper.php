<?php

declare(strict_types=1);

namespace App\Modules\Carta\Mappers;

use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\ImagenSitio;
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
            'imagen' => self::url($plato->imagen),
            'imagen_credito' => $plato->imagen_credito,
            'disponible' => $plato->disponible,
        ];
    }

    /** @return array<string, mixed> */
    public static function imagenSitio(ImagenSitio $imagen): array
    {
        return [
            'clave' => $imagen->clave,
            'nombre' => $imagen->nombre,
            'imagen' => self::url($imagen->imagen),
            'imagen_credito' => $imagen->imagen_credito,
        ];
    }

    private static function url(?string $archivo): ?string
    {
        return $archivo === null ? null : "/v1/imagenes/{$archivo}";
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
