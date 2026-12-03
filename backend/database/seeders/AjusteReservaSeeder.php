<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Reservas\Models\AjusteReserva;
use Illuminate\Database\Seeder;

class AjusteReservaSeeder extends Seeder
{
    public function run(): void
    {
        if (AjusteReserva::query()->doesntExist()) {
            (new AjusteReserva)->forceFill(['adelanto_por_persona' => config('reservas.adelanto_por_persona')])->save();
        }
    }
}
