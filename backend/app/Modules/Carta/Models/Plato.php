<?php

declare(strict_types=1);

namespace App\Modules\Carta\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('platos')]
final class Plato extends ModeloBase
{
    /** @return BelongsTo<CategoriaPlato, $this> */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaPlato::class, 'categoria_plato_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['disponible' => 'boolean', 'precio' => 'float'];
    }
}
