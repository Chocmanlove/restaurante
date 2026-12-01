<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('mesas')]
final class Mesa extends ModeloBase
{
    /** @return BelongsTo<Zona, $this> */
    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class, 'zona_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'sillas' => 'integer',
            'zona_id' => 'integer',
            'posicion_x' => 'integer',
            'posicion_y' => 'integer',
        ];
    }
}
