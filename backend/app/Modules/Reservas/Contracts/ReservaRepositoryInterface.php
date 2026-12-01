<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Contracts;

use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Support\Collection;

interface ReservaRepositoryInterface
{
    /** @return Collection<int, Turno> */
    public function turnosActivos(): Collection;

    /** @return list<int> */
    public function mesasOcupadas(string $fecha, int $turnoId): array;

    public function tieneReservaActiva(int $usuarioId, string $fecha, int $turnoId): bool;

    public function mesaTieneReservasDesde(int $mesaId, string $fecha): bool;

    /**
     * @param  array<string, mixed>  $datos
     * @param  list<int>  $mesaIds
     */
    public function crear(array $datos, array $mesaIds): Reserva;

    /** @return Collection<int, Reserva> */
    public function delUsuario(int $usuarioId): Collection;

    /** @return Collection<int, Reserva> */
    public function delDia(string $fecha, ?int $turnoId): Collection;

    public function buscar(string $uuid, ?int $usuarioId = null): ?Reserva;

    /** @param array<string, mixed> $cambios */
    public function cambiar(Reserva $reserva, array $cambios, bool $liberarMesas): Reserva;

    /** @return list<array{estado: string, turno: string, reservas: int, personas: int}> */
    public function resumen(string $desde, string $hasta): array;
}
