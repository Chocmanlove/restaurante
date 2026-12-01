<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table('zonas')]
final class Zona extends ModeloBase
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }
}
