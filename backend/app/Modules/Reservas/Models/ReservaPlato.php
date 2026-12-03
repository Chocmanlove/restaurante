<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('reserva_plato')]
final class ReservaPlato extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['cantidad' => 'integer', 'precio_unitario' => 'float'];
    }
}
