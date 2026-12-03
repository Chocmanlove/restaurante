<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Core\Errors\ErrorDominio;
use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\DTOs\Asignacion;
use App\Modules\Reservas\Errors\ErrorReserva;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Support\Collection;

/** Mapa del salón y mesas que se pueden elegir para un grupo en una fecha y turno. */
final class SeleccionMesaService
{
    public function __construct(
        private readonly ReservaRepositoryInterface $reservas,
        private readonly InventarioMesasInterface $inventario,
    ) {}

    public function turnoDeHora(string $hora): Turno
    {
        $intervalo = config('reservas.intervalo_minutos');

        return $this->reservas->turnosActivos()
            ->first(fn (Turno $turno) => in_array($hora, $turno->horas($intervalo), true))
            ?? throw new ErrorDominio(ErrorReserva::FueraDePlazo, 'La hora seleccionada no está disponible.');
    }

    /** Turno en el que se atiende a quien llega ahora sin reserva. */
    public function turnoActual(bool $fueraDeHorario): Turno
    {
        $ahora = now()->format('H:i');
        $turnos = $this->reservas->turnosActivos();

        // Fuera de horario se anota en el último turno del día.
        return $turnos->first(fn (Turno $t) => substr($t->hora_ultima_reserva, 0, 5) >= $ahora)
            ?? ($fueraDeHorario ? $turnos->last() : null)
            ?? throw new ErrorDominio(ErrorReserva::FueraDePlazo, 'La atención del día ha finalizado. Marque «Atender fuera de horario» para registrar al cliente.');
    }

    /** @return array{mesas: list<array<string, mixed>>, opciones: list<array<string, mixed>>} */
    public function mapa(string $fecha, int $turnoId, int $personas, bool $esCliente): array
    {
        $mesas = $this->inventario->plano();
        $ocupadas = $this->reservas->mesasOcupadas($fecha, $turnoId);
        $porId = $mesas->keyBy('id');

        return [
            'mesas' => $mesas->map(fn (Mesa $m) => [
                'uuid' => $m->uuid,
                'numero' => $m->numero,
                'sillas' => $m->sillas,
                'zona' => $m->zona->nombre,
                'posicion_x' => $m->posicion_x,
                'posicion_y' => $m->posicion_y,
                'estado' => match (true) {
                    $m->motivo_averia !== null => 'averiada',
                    in_array($m->id, $ocupadas, true) => 'ocupada',
                    default => 'libre',
                },
            ])->values()->all(),
            'opciones' => array_map(function (Asignacion $opcion) use ($porId): array {
                $elegidas = array_map(fn (int $id): Mesa => $porId[$id], $opcion->mesaIds);

                return [
                    'clave' => $this->clave($opcion, $porId),
                    'mesas' => array_map(fn (Mesa $m) => $m->uuid, $elegidas),
                    'sillas' => array_sum(array_map(fn (Mesa $m) => $m->sillas, $elegidas)),
                ];
            }, $this->opciones($fecha, $turnoId, $personas, $esCliente)),
        ];
    }

    public function elegida(string $clave, string $fecha, int $turnoId, int $personas, bool $esCliente): Asignacion
    {
        $porId = $this->inventario->plano()->keyBy('id');

        foreach ($this->opciones($fecha, $turnoId, $personas, $esCliente) as $opcion) {
            if ($this->clave($opcion, $porId) === $clave) {
                return $opcion;
            }
        }

        throw new ErrorDominio(ErrorReserva::MesaNoDisponible);
    }

    /**
     * Un cliente solo une mesas si su grupo no cabe en ninguna suelta.
     *
     * @return list<Asignacion>
     */
    private function opciones(string $fecha, int $turnoId, int $personas, bool $esCliente): array
    {
        $ocupadas = $this->reservas->mesasOcupadas($fecha, $turnoId);
        $libres = array_filter($this->inventario->mesasActivas(), fn ($m) => ! in_array($m->id, $ocupadas, true));
        $idsLibres = array_map(fn ($m) => $m->id, $libres);
        $sueltas = array_values(array_map(
            fn ($m) => new Asignacion([$m->id], null, true),
            array_filter($libres, fn ($m) => $m->sillas >= $personas),
        ));

        if ($esCliente && $sueltas !== []) {
            return $sueltas;
        }

        $uniones = array_map(
            fn (UnionMesas $u) => new Asignacion($u->mesaIds, $u->id, true),
            array_filter($this->inventario->unionesActivas(), fn (UnionMesas $u) => $u->capacidad >= $personas
                && array_diff($u->mesaIds, $idsLibres) === []),
        );

        return [...$sueltas, ...array_values($uniones)];
    }

    /** @param Collection<int, Mesa> $porId */
    private function clave(Asignacion $opcion, Collection $porId): string
    {
        $numeros = array_map(fn (int $id) => $porId[$id]->numero, $opcion->mesaIds);
        sort($numeros, SORT_NATURAL);

        return implode('+', $numeros);
    }
}
