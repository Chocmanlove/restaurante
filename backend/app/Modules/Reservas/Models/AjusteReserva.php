<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;

/** Una sola fila con los montos que el administrador puede cambiar. */
#[Table('ajustes_reserva')]
final class AjusteReserva extends ModeloBase
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['adelanto_por_persona' => 'float'];
    }
}
