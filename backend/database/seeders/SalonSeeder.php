<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Mesas\Models\Combinacion;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Mesas\Models\Zona;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Database\Seeder;

class SalonSeeder extends Seeder
{
    private const ZONAS = [
        'Salón principal' => ['M1' => 4, 'M2' => 4, 'M3' => 4, 'M4' => 4],
        'Terraza' => ['M5' => 2, 'M6' => 2],
        'Privado' => ['M7' => 6, 'M8' => 6],
    ];

    private const UNIONES = [
        [['M1', 'M2'], 6],
        [['M3', 'M4'], 6],
        [['M1', 'M2', 'M3'], 8],
        [['M5', 'M6'], 4],
        [['M7', 'M8'], 10],
    ];

    private const TURNOS = [['Almuerzo', '12:00', '16:30'], ['Cena', '17:00', '21:00']];

    public function run(): void
    {
        $this->mesas();
        $this->uniones();

        foreach (self::TURNOS as [$nombre, $inicio, $ultima]) {
            Turno::query()->firstOrCreate(
                ['nombre' => $nombre],
                ['hora_inicio' => $inicio, 'hora_ultima_reserva' => $ultima],
            );
        }
    }

    private function mesas(): void
    {
        $fila = 0;

        foreach (self::ZONAS as $nombre => $mesas) {
            $zona = Zona::query()->firstOrCreate(['nombre' => $nombre]);
            $columna = 0;

            foreach ($mesas as $numero => $sillas) {
                Mesa::query()->firstOrCreate(['numero' => $numero], [
                    'zona_id' => $zona->id,
                    'sillas' => $sillas,
                    'posicion_x' => $columna++,
                    'posicion_y' => $fila,
                ]);
            }

            $fila++;
        }
    }

    private function uniones(): void
    {
        foreach (self::UNIONES as [$numeros, $capacidad]) {
            $union = Combinacion::query()->firstOrCreate(
                ['nombre' => implode(' + ', $numeros)],
                ['capacidad' => $capacidad],
            );
            $union->mesas()->sync(Mesa::query()->whereIn('numero', $numeros)->pluck('id'));
        }
    }
}
