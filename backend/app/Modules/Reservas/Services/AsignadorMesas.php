<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Reservas\DTOs\Asignacion;

final class AsignadorMesas
{
    /**
     * Mesa libre más pequeña donde entre el grupo; si no hay, la unión con menos mesas y
     * menos sillas sobrantes. Primero intenta en la zona preferida.
     *
     * @param  list<MesaDisponible>  $libres
     * @param  list<UnionMesas>  $uniones
     */
    public function asignar(int $personas, array $libres, array $uniones, ?int $zonaId = null): ?Asignacion
    {
        if ($zonaId !== null) {
            $enZona = array_values(array_filter($libres, fn (MesaDisponible $m) => $m->zonaId === $zonaId));
            $asignacion = $this->buscar($personas, $enZona, $uniones, true);

            if ($asignacion !== null) {
                return $asignacion;
            }
        }

        return $this->buscar($personas, $libres, $uniones, $zonaId === null);
    }

    /**
     * @param  list<MesaDisponible>  $libres
     * @param  list<UnionMesas>  $uniones
     */
    private function buscar(int $personas, array $libres, array $uniones, bool $zonaRespetada): ?Asignacion
    {
        $mesa = $this->mesaSimple($personas, $libres);

        if ($mesa !== null) {
            return new Asignacion([$mesa->id], null, $zonaRespetada);
        }

        $union = $this->union($personas, $libres, $uniones);

        return $union === null ? null : new Asignacion($union->mesaIds, $union->id, $zonaRespetada);
    }

    /** @param list<MesaDisponible> $libres */
    private function mesaSimple(int $personas, array $libres): ?MesaDisponible
    {
        $aptas = array_filter($libres, fn (MesaDisponible $m) => $m->sillas >= $personas);
        usort($aptas, fn (MesaDisponible $a, MesaDisponible $b) => [$a->sillas, $a->id] <=> [$b->sillas, $b->id]);

        return $aptas[0] ?? null;
    }

    /**
     * @param  list<MesaDisponible>  $libres
     * @param  list<UnionMesas>  $uniones
     */
    private function union(int $personas, array $libres, array $uniones): ?UnionMesas
    {
        $idsLibres = array_map(fn (MesaDisponible $m) => $m->id, $libres);
        $aptas = array_filter(
            $uniones,
            fn (UnionMesas $u) => $u->capacidad >= $personas && array_diff($u->mesaIds, $idsLibres) === [],
        );
        usort($aptas, fn (UnionMesas $a, UnionMesas $b) => [count($a->mesaIds), $a->capacidad, $a->id]
            <=> [count($b->mesaIds), $b->capacidad, $b->id]);

        return $aptas[0] ?? null;
    }
}
