<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Mesas\Mappers\ZonaMapper;
use App\Modules\Mesas\Models\Zona;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

final class ZonaRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return Zona::class;
    }

    public function relaciones(): array
    {
        return [];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('zonas', 'nombre')->ignore($actual?->id)],
            'activa' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return ZonaMapper::aRespuesta($modelo);
    }

    public function desactivar(Model $modelo): void
    {
        $modelo->update(['activa' => false]);
    }
}
