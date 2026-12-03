<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Core\Errors\ErrorDominio;
use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\DTOs\Asignacion;
use App\Modules\Reservas\Errors\ErrorReserva;
use App\Modules\Reservas\Models\EstadoReserva;
use App\Modules\Reservas\Models\Reserva;
use Illuminate\Database\UniqueConstraintViolationException;

/** Traspasa una reserva a otra mesa sin tocar su código, sus platos ni su adelanto. */
final class CambioMesaService
{
    public function __construct(
        private readonly ReservaRepositoryInterface $reservas,
        private readonly InventarioMesasInterface $inventario,
        private readonly AsignadorMesas $asignador,
    ) {}

    /** @return list<array{clave: string, mesas: list<string>, zona: string, sillas: int}> */
    public function destinos(string $uuid): array
    {
        $reserva = $this->movible($uuid);
        $mesas = $this->inventario->plano()->keyBy('id');

        return array_map(function (Asignacion $destino) use ($mesas): array {
            $elegidas = array_map(fn (int $id): Mesa => $mesas[$id], $destino->mesaIds);

            return [
                'clave' => implode('+', array_map(fn (Mesa $m) => $m->numero, $elegidas)),
                'mesas' => array_map(fn (Mesa $m) => $m->numero, $elegidas),
                'zona' => $elegidas[0]->zona->nombre,
                'sillas' => array_sum(array_map(fn (Mesa $m) => $m->sillas, $elegidas)),
            ];
        }, $this->opciones($reserva));
    }

    public function cambiar(string $uuid, string $clave): Reserva
    {
        $reserva = $this->movible($uuid);

        $numeros = $this->inventario->plano()->pluck('numero', 'id');

        foreach ($this->opciones($reserva) as $destino) {
            if (implode('+', array_map(fn (int $id) => $numeros[$id], $destino->mesaIds)) === $clave) {
                try {
                    return $this->reservas->moverMesas($reserva, $destino->mesaIds, $destino->combinacionId);
                } catch (UniqueConstraintViolationException) {
                    break;
                }
            }
        }

        throw new ErrorDominio(ErrorReserva::MesaNoDisponible);
    }

    /**
     * Mueve sola una reserva que aún no llega; devuelve nulo si no hay dónde ponerla.
     * Los clientes ya sentados los traspasa el mesero.
     */
    public function reubicar(Reserva $reserva): ?Reserva
    {
        if ($reserva->estado !== EstadoReserva::Confirmada) {
            return null;
        }

        $zonaId = $reserva->zona_preferida_id ?? $reserva->mesas->first()?->zona_id;
        $destino = $this->asignador->asignar(
            $this->personas($reserva),
            $this->libres($reserva),
            $this->inventario->unionesActivas(),
            $zonaId === null ? null : (int) $zonaId,
        );

        try {
            return $destino === null ? null : $this->reservas->moverMesas($reserva, $destino->mesaIds, $destino->combinacionId);
        } catch (UniqueConstraintViolationException) {
            return null;
        }
    }

    private function movible(string $uuid): Reserva
    {
        $reserva = $this->reservas->buscar($uuid);

        if ($reserva === null || ! in_array($reserva->estado, [EstadoReserva::Confirmada, EstadoReserva::Llego], true)) {
            throw new ErrorDominio(ErrorReserva::EstadoNoPermitido, 'Solo se cambia la mesa de reservas en curso o confirmadas.');
        }

        return $reserva;
    }

    /** @return list<Asignacion> mesas sueltas y uniones libres donde entra el grupo */
    private function opciones(Reserva $reserva): array
    {
        $libres = $this->libres($reserva);
        $idsLibres = array_map(fn (MesaDisponible $m) => $m->id, $libres);
        $personas = $this->personas($reserva);
        $sueltas = array_map(
            fn (MesaDisponible $m) => new Asignacion([$m->id], null, true),
            array_filter($libres, fn (MesaDisponible $m) => $m->sillas >= $personas),
        );
        $uniones = array_map(
            fn (UnionMesas $u) => new Asignacion($u->mesaIds, $u->id, true),
            array_filter($this->inventario->unionesActivas(), fn (UnionMesas $u) => $u->capacidad >= $personas
                && array_diff($u->mesaIds, $idsLibres) === []),
        );
        $actual = $reserva->mesas->modelKeys();

        return array_values(array_filter(
            [...$sueltas, ...$uniones],
            fn (Asignacion $a) => array_diff($a->mesaIds, $actual) !== [] || count($a->mesaIds) !== count($actual),
        ));
    }

    /** @return list<MesaDisponible> operativas y sin otra reserva; las propias cuentan como libres */
    private function libres(Reserva $reserva): array
    {
        $ocupadas = array_diff(
            $this->reservas->mesasOcupadas(substr($reserva->fecha, 0, 10), (int) $reserva->turno_id),
            $reserva->mesas->modelKeys(),
        );

        return array_values(array_filter(
            $this->inventario->mesasActivas(),
            fn (MesaDisponible $m) => ! in_array($m->id, $ocupadas, true),
        ));
    }

    private function personas(Reserva $reserva): int
    {
        return $reserva->adultos + $reserva->ninos;
    }
}
