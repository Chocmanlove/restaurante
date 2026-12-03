<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Mappers;

use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\ReservaPlato;

final class ReservaMapper
{
    /** @return array<string, mixed> */
    public static function aRespuesta(Reserva $reserva): array
    {
        return [
            'uuid' => $reserva->uuid,
            'codigo' => $reserva->codigo,
            'estado' => $reserva->estado->value,
            'fuera_de_horario' => (bool) $reserva->fuera_de_horario,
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
            'platos' => self::platos($reserva),
            'total' => $reserva->total,
            'adelanto' => $reserva->adelanto,
            'metodo_pago' => $reserva->metodo_pago,
            'estado_pago' => $reserva->estado_pago?->value,
            'devolucion_hasta' => $reserva->adelanto === null ? null : $reserva->limiteDevolucion()->format('Y-m-d H:i'),
        ];
    }

    /** @return array<string, mixed> */
    public static function paraCocina(Reserva $reserva): array
    {
        return [
            'codigo' => $reserva->codigo,
            'hora' => substr($reserva->hora, 0, 5),
            'estado' => $reserva->estado->value,
            'alergias' => $reserva->alergias,
            'comentarios' => $reserva->comentarios,
            'platos' => self::platos($reserva),
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function platos(Reserva $reserva): array
    {
        return $reserva->platos->map(fn (ReservaPlato $p) => [
            'nombre' => $p->nombre,
            'cantidad' => $p->cantidad,
            'precio_unitario' => $p->precio_unitario,
        ])->values()->all();
    }
}
