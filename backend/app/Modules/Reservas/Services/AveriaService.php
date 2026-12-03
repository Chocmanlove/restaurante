<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Models\Reserva;

final class AveriaService
{
    public function __construct(
        private readonly InventarioMesasInterface $inventario,
        private readonly ReservaRepositoryInterface $reservas,
        private readonly CambioMesaService $cambios,
    ) {}

    /** @return list<array<string, mixed>> */
    public function mesas(): array
    {
        return $this->inventario->plano()->map($this->mesa(...))->values()->all();
    }

    /** Con motivo nulo la mesa vuelve a estar operativa. */
    public function cambiar(string $uuid, ?string $motivo): array
    {
        $mesa = $this->inventario->cambiarAveria($uuid, $motivo)
            ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);

        $reubicadas = $motivo === null ? [] : $this->reubicarPendientes($mesa);

        return [...$this->mesa($mesa), 'reubicadas' => $reubicadas];
    }

    /** @return list<array{codigo: string, mesas: list<string>}> */
    private function reubicarPendientes(Mesa $mesa): array
    {
        return $this->reservas->pendientesDeMesa($mesa->id, now()->toDateString())
            ->load('mesas')
            ->map(fn (Reserva $r) => $this->cambios->reubicar($r))
            ->filter()
            ->map(fn (Reserva $r) => ['codigo' => $r->codigo, 'mesas' => $r->mesas->pluck('numero')->all()])
            ->values()->all();
    }

    /**
     * Lista las reservas que siguen en una mesa averiada: sentadas o sin otro sitio.
     *
     * @return array<string, mixed>
     */
    private function mesa(Mesa $mesa): array
    {
        $afectadas = $mesa->motivo_averia === null
            ? []
            : $this->reservas->pendientesDeMesa($mesa->id, now()->toDateString())
                ->map(fn (Reserva $r) => [
                    'codigo' => $r->codigo,
                    'fecha' => substr($r->fecha, 0, 10),
                    'hora' => substr($r->hora, 0, 5),
                    'nombre_contacto' => $r->nombre_contacto,
                    'estado' => $r->estado->value,
                ])->values()->all();

        return [
            'uuid' => $mesa->uuid,
            'numero' => $mesa->numero,
            'sillas' => $mesa->sillas,
            'zona' => $mesa->zona->nombre,
            'motivo_averia' => $mesa->motivo_averia,
            'reservas_afectadas' => $afectadas,
        ];
    }
}
