<?php

declare(strict_types=1);

namespace App\Modules\Carta\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Carta\Mappers\CartaMapper;
use App\Modules\Carta\Models\CategoriaPlato;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

final class CategoriaPlatoRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return CategoriaPlato::class;
    }

    public function relaciones(): array
    {
        return [];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('categorias_platos', 'nombre')->ignore($actual?->id)],
            'orden' => ['required', 'integer', 'between:0,1000'],
            'activa' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return CartaMapper::categoria($modelo);
    }

    public function desactivar(Model $modelo): void
    {
        $modelo->update(['activa' => false]);
    }
}
