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

    case PlatoNoDisponible = 'PLATO_NO_DISPONIBLE';
    case PagoRechazado = 'PAGO_RECHAZADO';

    case MesaNoDisponible = 'MESA_NO_DISPONIBLE';

    public function codigo(): string
    {
        return $this->value;
    }

    public function categoria(): Categoria
    {
        return match ($this) {
            self::FueraDePlazo, self::ExcedeCapacidad, self::PagoRechazado => Categoria::Invalido,
            default => Categoria::Conflicto,
        };
    }

    public function mensaje(): string
    {
        return match ($this) {
            self::PlatoNoDisponible => 'Uno de los platos seleccionados ya no está disponible.',
            self::PagoRechazado => 'El pago fue rechazado. Le sugerimos utilizar otro medio de pago.',
            self::MesaNoDisponible => 'La mesa seleccionada ya no está disponible.',
            self::SinDisponibilidad => 'No hay mesas disponibles en el turno seleccionado.',
            self::DuplicadaEnTurno => 'Usted ya cuenta con una reserva en este turno.',
            self::NoCancelable => 'Esta reserva ya no puede cancelarse.',
            self::EstadoNoPermitido => 'No se puede cambiar la reserva a ese estado.',
            self::FueraDePlazo => 'La fecha u hora está fuera del plazo para reservar.',
            self::ExcedeCapacidad => 'El grupo supera el número máximo de personas permitido para reservas en línea.',
        };
    }
}
