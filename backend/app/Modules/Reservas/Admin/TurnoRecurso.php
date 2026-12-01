<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Admin;

use App\Core\Crud\RecursoCrud;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

final class TurnoRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return Turno::class;
    }

    public function relaciones(): array
    {
        return [];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'nombre' => ['required', 'string', 'max:40', Rule::unique('turnos', 'nombre')->ignore($actual?->id)],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_ultima_reserva' => ['required', 'date_format:H:i', 'after_or_equal:hora_inicio'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return [
            'uuid' => $modelo->uuid,
            'nombre' => $modelo->nombre,
            'hora_inicio' => substr($modelo->hora_inicio, 0, 5),
            'hora_ultima_reserva' => substr($modelo->hora_ultima_reserva, 0, 5),
            'activo' => $modelo->activo,
        ];
    }

    public function desactivar(Model $modelo): void
    {
        $modelo->update(['activo' => false]);
    }
}
