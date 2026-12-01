<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Models;

enum Rol: string
{
    case Cliente = 'cliente';
    case Recepcion = 'recepcion';
    case Administrador = 'administrador';
}
