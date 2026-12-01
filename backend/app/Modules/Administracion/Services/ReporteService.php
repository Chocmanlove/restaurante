<?php

declare(strict_types=1);

namespace App\Modules\Administracion\Services;

use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;

final class ReporteService
{
    public function __construct(private readonly ReservaRepositoryInterface $reservas) {}

    /** @return list<array{estado: string, turno: string, reservas: int, personas: int}> */
    public function reservas(string $desde, string $hasta): array
    {
        return $this->reservas->resumen($desde, $hasta);
    }
}
