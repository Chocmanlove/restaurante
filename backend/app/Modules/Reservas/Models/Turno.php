<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Support\Carbon;

#[Table('turnos')]
final class Turno extends ModeloBase
{
    /** @return list<string> horas de llegada en formato HH:mm */
    public function horas(int $intervalo): array
    {
        $hora = Carbon::createFromFormat('H:i', substr($this->hora_inicio, 0, 5));
        $ultima = Carbon::createFromFormat('H:i', substr($this->hora_ultima_reserva, 0, 5));
        $horas = [];

        while ($hora->lessThanOrEqualTo($ultima)) {
            $horas[] = $hora->format('H:i');
            $hora->addMinutes($intervalo);
        }

        return $horas;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
