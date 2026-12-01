<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\DTOs\Asignacion;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Support\Carbon;

final class DisponibilidadService
{
    public function __construct(
        private readonly ReservaRepositoryInterface $reservas,
        private readonly InventarioMesasInterface $inventario,
        private readonly AsignadorMesas $asignador,
    ) {}

    public function asignacion(string $fecha, int $turnoId, int $personas, ?int $zonaId): ?Asignacion
    {
        $ocupadas = $this->reservas->mesasOcupadas($fecha, $turnoId);
        $libres = array_values(array_filter(
            $this->inventario->mesasActivas(),
            fn (MesaDisponible $mesa) => ! in_array($mesa->id, $ocupadas, true),
        ));

        return $this->asignador->asignar($personas, $libres, $this->inventario->unionesActivas(), $zonaId);
    }

    public function dentroDelPlazo(string $fecha, string $hora): bool
    {
        $llegada = Carbon::createFromFormat('Y-m-d H:i', "{$fecha} {$hora}");
        $minima = now()->addHours(config('reservas.anticipacion_minima_horas'));
        $maxima = now()->addDays(config('reservas.anticipacion_maxima_dias'))->endOfDay();

        return $llegada->betweenIncluded($minima, $maxima);
    }

    /** @return list<array<string, mixed>> */
    public function consultar(string $fecha, int $personas, ?string $zonaUuid): array
    {
        $zonaId = $this->inventario->idZona($zonaUuid);

        return $this->reservas->turnosActivos()
            ->map(fn (Turno $turno) => $this->turno($turno, $fecha, $personas, $zonaId))
            ->values()->all();
    }

    /** @return array<string, mixed> */
    private function turno(Turno $turno, string $fecha, int $personas, ?int $zonaId): array
    {
        $asignacion = $this->asignacion($fecha, $turno->id, $personas, $zonaId);
        $horas = $asignacion === null ? [] : array_values(array_filter(
            $turno->horas(config('reservas.intervalo_minutos')),
            fn (string $hora) => $this->dentroDelPlazo($fecha, $hora),
        ));

        return [
            'uuid' => $turno->uuid,
            'nombre' => $turno->nombre,
            'horas' => $horas,
            'zona_disponible' => $asignacion?->zonaRespetada ?? false,
        ];
    }
}
