<?php

declare(strict_types=1);

namespace App\Modules\Carta\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Carta\Mappers\CartaMapper;
use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\Plato;
use Illuminate\Database\Eloquent\Model;

final class PlatoRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return Plato::class;
    }

    public function relaciones(): array
    {
        return ['categoria'];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'categoria_uuid' => ['required', 'exists:categorias_platos,uuid'],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            'precio' => ['nullable', 'numeric', 'between:0,9999.99'],
            'disponible' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $datos['categoria_plato_id'] = CategoriaPlato::query()->where('uuid', $datos['categoria_uuid'])->value('id');
        unset($datos['categoria_uuid']);
        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return [...CartaMapper::plato($modelo), 'categoria' => CartaMapper::categoria($modelo->categoria)];
    }

    public function desactivar(Model $modelo): void
    {
        $modelo->update(['disponible' => false]);
    }
}
