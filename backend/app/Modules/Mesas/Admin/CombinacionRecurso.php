<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Mesas\Models\Combinacion;
use App\Modules\Mesas\Models\Mesa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

final class CombinacionRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return Combinacion::class;
    }

    public function relaciones(): array
    {
        return ['mesas'];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60'],
            'capacidad' => ['required', 'integer', 'between:2,40'],
            'mesas' => ['required', 'array', 'min:2'],
            'mesas.*' => ['required', 'distinct', 'exists:mesas,uuid'],
            'activa' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $mesas = Mesa::query()->whereIn('uuid', $datos['mesas'])->get();

        if ($datos['capacidad'] > $mesas->sum('sillas')) {
            throw ValidationException::withMessages([
                'capacidad' => ['La capacidad no puede superar la suma de sillas de las mesas.'],
            ]);
        }

        unset($datos['mesas']);
        $modelo->fill($datos)->save();
        $modelo->mesas()->sync($mesas->pluck('id'));
    }

    public function mapear(Model $modelo): array
    {
        return [
            'uuid' => $modelo->uuid,
            'nombre' => $modelo->nombre,
            'capacidad' => $modelo->capacidad,
            'activa' => $modelo->activa,
            'mesas' => $modelo->mesas->map(fn (Mesa $m) => ['uuid' => $m->uuid, 'numero' => $m->numero])->all(),
        ];
    }

    public function desactivar(Model $modelo): void
    {
        $modelo->update(['activa' => false]);
    }
}
