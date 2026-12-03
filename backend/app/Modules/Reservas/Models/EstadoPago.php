<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

enum EstadoPago: string
{
    case Pagado = 'pagado';
    case Devuelto = 'devuelto';
    case Retenido = 'retenido';
}
