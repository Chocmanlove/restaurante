<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('combinaciones')]
final class Combinacion extends ModeloBase
{
    /** @return BelongsToMany<Mesa, $this> */
    public function mesas(): BelongsToMany
    {
        return $this->belongsToMany(Mesa::class, 'combinacion_mesa', 'combinacion_id', 'mesa_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['activa' => 'boolean', 'capacidad' => 'integer'];
    }
}
