<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\Mappers\MesaMapper;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Mappers\ReservaMapper;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\Turno;

final class RecepcionService
{
    public function __construct(
        private readonly ReservaRepositoryInterface $reservas,
        private readonly InventarioMesasInterface $inventario,
    ) {}

    /** @return list<array<string, mixed>> */
    public function turnos(): array
    {
        return $this->reservas->turnosActivos()
            ->map(fn (Turno $t) => ['uuid' => $t->uuid, 'nombre' => $t->nombre])
            ->values()->all();
    }

    /** @return list<array<string, mixed>> */
    public function reservasDelDia(string $fecha, ?string $turnoUuid): array
    {
        return $this->reservas->delDia($fecha, $this->idTurno($turnoUuid))
            ->map(ReservaMapper::aRespuesta(...))->values()->all();
    }

    /**
     * Sin datos de contacto ni de pago: la cocina no los necesita.
     *
     * @return list<array<string, mixed>>
     */
    public function pedidosDeCocina(string $fecha): array
    {
        return $this->reservas->delDia($fecha, null)
            ->filter(fn (Reserva $r) => ! $r->estado->liberaMesas() && $r->platos->isNotEmpty())
            ->map(ReservaMapper::paraCocina(...))->values()->all();
    }

    /** @return list<array<string, mixed>> */
    public function plano(string $fecha, string $turnoUuid): array
    {
        $ocupantes = [];

        foreach ($this->reservas->delDia($fecha, $this->idTurno($turnoUuid)) as $reserva) {
            if (! $reserva->estado->liberaMesas()) {
                foreach ($reserva->mesas as $mesa) {
                    $ocupantes[$mesa->id] = $reserva;
                }
            }
        }

        return $this->inventario->plano()
            ->map(fn (Mesa $mesa) => $this->mesa($mesa, $ocupantes[$mesa->id] ?? null))
            ->values()->all();
    }

    /** @return array<string, mixed> */
    private function mesa(Mesa $mesa, ?Reserva $reserva): array
    {
        return [
            ...MesaMapper::aRespuesta($mesa),
            'estado' => $reserva?->estado->value ?? ($mesa->motivo_averia === null ? 'libre' : 'averiada'),
            'codigo_reserva' => $reserva?->codigo,
        ];
    }

    private function idTurno(?string $uuid): ?int
    {
        if ($uuid === null) {
            return null;
        }

        return $this->reservas->turnosActivos()->firstWhere('uuid', $uuid)?->id ?? 0;
    }
}
