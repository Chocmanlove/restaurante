<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Contracts;

use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Reservas\DTOs\DatosReserva;
use App\Modules\Reservas\DTOs\Pedido;
use App\Modules\Reservas\Models\EstadoReserva;
use App\Modules\Reservas\Models\Reserva;
use Illuminate\Support\Collection;

interface ReservaServiceInterface
{
    /** @return array{0: Reserva, 1: bool} reserva creada y si se respetó la zona */
    public function reservar(Usuario $usuario, string $fecha, string $hora, DatosReserva $datos, Pedido $pedido): array;

    /** @return array{0: Reserva, 1: bool} */
    public function registrarSinReserva(string $nombre, ?string $celular, DatosReserva $datos, bool $fueraDeHorario = false): array;

    /** @return Collection<int, Reserva> */
    public function delUsuario(Usuario $usuario): Collection;

    public function buscar(string $uuid, ?Usuario $usuario = null): Reserva;

    public function cancelar(Usuario $usuario, string $uuid): Reserva;

    public function cambiarEstado(string $uuid, EstadoReserva $estado): Reserva;
}
