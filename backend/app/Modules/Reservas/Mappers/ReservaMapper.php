<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Mappers;

use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Models\Reserva;

final class ReservaMapper
{
    /** @return array<string, mixed> */
    public static function aRespuesta(Reserva $reserva): array
    {
        return [
            'uuid' => $reserva->uuid,
            'codigo' => $reserva->codigo,
            'estado' => $reserva->estado->value,
            'fecha' => substr($reserva->fecha, 0, 10),
            'hora' => substr($reserva->hora, 0, 5),
            'turno' => $reserva->turno->nombre,
            'nombre_contacto' => $reserva->nombre_contacto,
            'celular_contacto' => $reserva->celular_contacto,
            'adultos' => $reserva->adultos,
            'ninos' => $reserva->ninos,
            'bebes' => $reserva->bebes,
            'ocasion' => $reserva->ocasion,
            'movilidad_reducida' => $reserva->movilidad_reducida,
            'alergias' => $reserva->alergias,
            'comentarios' => $reserva->comentarios,
            'mesas' => $reserva->mesas->map(fn (Mesa $m) => $m->numero)->values()->all(),
            'zonas' => $reserva->mesas->map(fn (Mesa $m) => $m->zona->nombre)->unique()->values()->all(),
        ];
    }
}
