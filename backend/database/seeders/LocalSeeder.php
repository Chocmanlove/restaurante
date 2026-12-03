<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Carta\Models\DatosLocal;
use Illuminate\Database\Seeder;

/** Datos de ejemplo; los reales se ponen desde el panel y el seeder no los pisa. */
class LocalSeeder extends Seeder
{
    private const EJEMPLO = [
        'direccion' => 'Av. Los Sabores 123, Cercado de Lima',
        'telefono' => '999 888 777',
        'ubicacion_mapa' => '-12.046374,-77.042793',
    ];

    public function run(): void
    {
        $local = DatosLocal::query()->first() ?? new DatosLocal;

        foreach (self::EJEMPLO as $campo => $valor) {
            $local->{$campo} ??= $valor;
        }

        $local->save();
    }
}
