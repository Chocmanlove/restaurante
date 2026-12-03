<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Models;

enum Rol: string
{
    case Cliente = 'cliente';
    case Mesero = 'mesero';
    case Cocinero = 'cocinero';
    case Administrador = 'administrador';
}
