<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Errors;

use App\Core\Errors\Categoria;
use App\Core\Errors\CodigoError;

enum ErrorReserva: string implements CodigoError
{
    case SinDisponibilidad = 'SIN_DISPONIBILIDAD';
    case DuplicadaEnTurno = 'RESERVA_DUPLICADA_EN_TURNO';
    case NoCancelable = 'RESERVA_NO_CANCELABLE';
    case EstadoNoPermitido = 'ESTADO_NO_PERMITIDO';
    case FueraDePlazo = 'FUERA_DE_PLAZO';
    case ExcedeCapacidad = 'GRUPO_EXCEDE_CAPACIDAD';

    public function codigo(): string
    {
        return $this->value;
    }

    public function categoria(): Categoria
    {
        return match ($this) {
            self::FueraDePlazo, self::ExcedeCapacidad => Categoria::Invalido,
            default => Categoria::Conflicto,
        };
    }

    public function mensaje(): string
    {
        return match ($this) {
            self::SinDisponibilidad => 'No hay mesas libres en ese turno.',
            self::DuplicadaEnTurno => 'Ya tienes una reserva en ese turno.',
            self::NoCancelable => 'Esta reserva ya no se puede cancelar.',
            self::EstadoNoPermitido => 'No se puede cambiar la reserva a ese estado.',
            self::FueraDePlazo => 'La fecha u hora está fuera del plazo para reservar.',
            self::ExcedeCapacidad => 'El grupo supera el máximo de personas para reservar en la web.',
        };
    }
}
