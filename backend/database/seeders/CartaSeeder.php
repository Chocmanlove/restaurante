<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Carta\Models\CategoriaPlato;
use Illuminate\Database\Seeder;

/** Platos de ejemplo, sin precio: se completan desde el panel de administración. */
class CartaSeeder extends Seeder
{
    private const CARTA = [
        'Entradas' => [
            'Causa limeña' => 'Papa amarilla, ají y relleno de pollo.',
            'Papa a la huancaína' => 'Papa con crema de ají amarillo y queso.',
        ],
        'Platos de fondo' => [
            'Lomo saltado' => 'Carne al wok con cebolla, tomate, papas fritas y arroz.',
            'Ají de gallina' => 'Gallina deshilachada en crema de ají amarillo.',
            'Arroz con pollo' => 'Arroz verde con culantro, pollo y salsa criolla.',
            'Seco de res con frejoles' => 'Guiso con culantro y chicha de jora.',
        ],
        'Postres' => [
            'Suspiro a la limeña' => 'Manjar blanco y merengue.',
            'Mazamorra morada' => 'Maíz morado y frutas.',
        ],
    ];

    public function run(): void
    {
        $orden = 0;

        foreach (self::CARTA as $nombre => $platos) {
            $categoria = CategoriaPlato::query()->firstOrCreate(['nombre' => $nombre], ['orden' => ++$orden]);

            foreach ($platos as $plato => $descripcion) {
                $categoria->platos()->firstOrCreate(['nombre' => $plato], ['descripcion' => $descripcion]);
            }
        }
    }
}
