<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Carta\Models\CategoriaPlato;
use Illuminate\Database\Seeder;

/** Platos y precios de ejemplo: los reales se ponen desde el panel de administración. */
class CartaSeeder extends Seeder
{
    private const CARTA = [
        'Entradas' => [
            'Causa limeña' => ['Papa amarilla, ají y relleno de pollo.', 18],
            'Papa a la huancaína' => ['Papa con crema de ají amarillo y queso.', 15],
        ],
        'Platos de fondo' => [
            'Lomo saltado' => ['Carne al wok con cebolla, tomate, papas fritas y arroz.', 38],
            'Ají de gallina' => ['Gallina deshilachada en crema de ají amarillo.', 32],
            'Arroz con pollo' => ['Arroz verde con culantro, pollo y salsa criolla.', 30],
            'Seco de res con frejoles' => ['Guiso con culantro y chicha de jora.', 36],
        ],
        'Postres' => [
            'Suspiro a la limeña' => ['Manjar blanco y merengue.', 14],
            'Mazamorra morada' => ['Maíz morado y frutas.', 12],
        ],
    ];

    public function run(): void
    {
        $orden = 0;

        foreach (self::CARTA as $nombre => $platos) {
            $categoria = CategoriaPlato::query()->firstOrCreate(['nombre' => $nombre], ['orden' => ++$orden]);

            foreach ($platos as $nombrePlato => [$descripcion, $precio]) {
                $plato = $categoria->platos()->firstOrCreate(
                    ['nombre' => $nombrePlato],
                    ['descripcion' => $descripcion, 'precio' => $precio],
                );

                if ($plato->precio === null) {
                    $plato->update(['precio' => $precio]);
                }
            }
        }
    }
}
