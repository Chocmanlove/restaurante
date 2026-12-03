<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Repositories;

use App\Modules\Reservas\Models\AjusteReserva;

class AjusteReservaRepository
{
    public function adelantoPorPersona(): float
    {
        return AjusteReserva::query()->first()?->adelanto_por_persona
            ?? (float) config('reservas.adelanto_por_persona');
    }

    public function cambiarAdelantoPorPersona(float $monto): void
    {
        $ajuste = AjusteReserva::query()->first() ?? new AjusteReserva;
        $ajuste->forceFill(['adelanto_por_persona' => $monto])->save();
    }
}
