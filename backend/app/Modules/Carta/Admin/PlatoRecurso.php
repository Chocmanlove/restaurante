<?php

declare(strict_types=1);

namespace App\Modules\Carta\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Carta\Mappers\CartaMapper;
use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\Plato;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
            'nombre' => ['required', 'string', 'max:100', $this->nombreLibre($actual)],
            'descripcion' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'between:0.10,9999.99'],
            'disponible' => ['sometimes', 'boolean'],
        ];
    }

    /** Compara en PHP para ignorar mayúsculas y espacios igual en SQLite y MySQL. */
    private function nombreLibre(?Model $actual): Closure
    {
        return function (string $campo, mixed $valor, Closure $fallar) use ($actual): void {
            $normalizar = fn (string $texto) => mb_strtolower(Str::squish($texto));
            $repetido = Plato::query()->get(['id', 'nombre'])->contains(
                fn (Plato $p) => $p->id !== $actual?->id && $normalizar($p->nombre) === $normalizar((string) $valor),
            );

            if ($repetido) {
                $fallar('Ya existe un plato con ese nombre.');
            }
        };
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $datos['categoria_plato_id'] = CategoriaPlato::query()->where('uuid', $datos['categoria_uuid'])->value('id');
        unset($datos['categoria_uuid']);
        $datos['nombre'] = Str::squish($datos['nombre']);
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
