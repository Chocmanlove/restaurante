<?php

declare(strict_types=1);

namespace App\Modules\Carta\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('categorias_platos')]
final class CategoriaPlato extends ModeloBase
{
    /** @return HasMany<Plato, $this> */
    public function platos(): HasMany
    {
        return $this->hasMany(Plato::class, 'categoria_plato_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['activa' => 'boolean', 'orden' => 'integer'];
    }
}
