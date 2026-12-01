<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

enum EstadoReserva: string
{
    case Confirmada = 'confirmada';
    case Llego = 'llego';
    case Completada = 'completada';
    case Cancelada = 'cancelada';
    case NoLlego = 'no_llego';

    public function puedePasarA(self $nuevo): bool
    {
        return match ($this) {
            self::Confirmada => in_array($nuevo, [self::Llego, self::NoLlego, self::Cancelada], true),
            self::Llego => $nuevo === self::Completada,
            default => false,
        };
    }

    public function liberaMesas(): bool
    {
        return $this === self::Cancelada || $this === self::NoLlego;
    }
}
