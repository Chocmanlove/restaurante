<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Modules\Mesas\DTOs\MesaDisponible;
use App\Modules\Mesas\DTOs\UnionMesas;
use App\Modules\Reservas\Services\AsignadorMesas;
use PHPUnit\Framework\TestCase;

final class AsignadorMesasTest extends TestCase
{
    /** @return list<MesaDisponible> */
    private function mesas(): array
    {
        return [
            new MesaDisponible(1, 4, 1),
            new MesaDisponible(2, 4, 1),
            new MesaDisponible(3, 4, 1),
            new MesaDisponible(5, 2, 2),
            new MesaDisponible(7, 6, 3),
            new MesaDisponible(8, 6, 3),
        ];
    }

    /** @return list<UnionMesas> */
    private function uniones(): array
    {
        return [
            new UnionMesas(1, 6, [1, 2]),
            new UnionMesas(3, 8, [1, 2, 3]),
            new UnionMesas(5, 10, [7, 8]),
        ];
    }

    public function test_elige_la_mesa_mas_pequena_donde_entra_el_grupo(): void
    {
        $asignacion = (new AsignadorMesas)->asignar(2, $this->mesas(), $this->uniones());

        $this->assertSame([5], $asignacion?->mesaIds);
        $this->assertNull($asignacion->combinacionId);
    }

    public function test_une_la_menor_cantidad_de_mesas(): void
    {
        $asignacion = (new AsignadorMesas)->asignar(8, $this->mesas(), $this->uniones());

        $this->assertSame([7, 8], $asignacion?->mesaIds);
    }

    public function test_usa_otra_union_si_una_mesa_esta_ocupada(): void
    {
        $libres = array_values(array_filter($this->mesas(), fn (MesaDisponible $m) => $m->id !== 7));

        $asignacion = (new AsignadorMesas)->asignar(8, $libres, $this->uniones());

        $this->assertSame([1, 2, 3], $asignacion?->mesaIds);
    }

    public function test_avisa_cuando_no_respeta_la_zona_preferida(): void
    {
        $asignacion = (new AsignadorMesas)->asignar(4, $this->mesas(), $this->uniones(), 2);

        $this->assertFalse($asignacion?->zonaRespetada);
    }

    public function test_devuelve_nulo_si_no_hay_espacio(): void
    {
        $this->assertNull((new AsignadorMesas)->asignar(11, $this->mesas(), $this->uniones()));
    }
}
