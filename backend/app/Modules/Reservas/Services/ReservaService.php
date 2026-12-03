<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Services;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Mesas\Contracts\InventarioMesasInterface;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Contracts\ReservaServiceInterface;
use App\Modules\Reservas\DTOs\DatosReserva;
use App\Modules\Reservas\DTOs\Pedido;
use App\Modules\Reservas\Errors\ErrorReserva;
use App\Modules\Reservas\Models\EstadoPago;
use App\Modules\Reservas\Models\EstadoReserva;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class ReservaService implements ReservaServiceInterface
{
    /** Cada choque significa que otra reserva tomó una mesa; alcanza para todo el salón. */
    private const INTENTOS = 30;

    private const REINTENTOS_POR_BLOQUEO = 5;

    public function __construct(
        private readonly ReservaRepositoryInterface $reservas,
        private readonly InventarioMesasInterface $inventario,
        private readonly DisponibilidadService $disponibilidad,
        private readonly ConnectionInterface $conexion,
        private readonly CobroSimulado $cobro,
    ) {}

    public function reservar(Usuario $usuario, string $fecha, string $hora, DatosReserva $datos, Pedido $pedido): array
    {
        $this->validarTamano($datos);
        $turno = $this->turnoDeHora($hora);

        if (! $this->disponibilidad->dentroDelPlazo($fecha, $hora)) {
            throw new ErrorDominio(ErrorReserva::FueraDePlazo);
        }

        $cobro = $this->cobro->cobrar($pedido, $datos->personas());

        return $this->guardar($turno, $datos, [
            ...$cobro->campos,
            'usuario_id' => $usuario->id,
            'nombre_contacto' => $usuario->nombre,
            'celular_contacto' => $usuario->celular,
            'fecha' => $fecha,
            'hora' => $hora,
            'estado' => EstadoReserva::Confirmada,
        ], $cobro->lineas);
    }

    public function registrarSinReserva(string $nombre, ?string $celular, DatosReserva $datos, bool $fueraDeHorario = false): array
    {
        $this->validarTamano($datos);
        $ahora = now()->format('H:i');
        $turnos = $this->reservas->turnosActivos();
        // Fuera de horario se anota en el último turno del día.
        $turno = $turnos->first(fn (Turno $t) => substr($t->hora_ultima_reserva, 0, 5) >= $ahora)
            ?? ($fueraDeHorario ? $turnos->last() : null)
            ?? throw new ErrorDominio(ErrorReserva::FueraDePlazo, 'La atención del día ha finalizado. Marque «Atender fuera de horario» para registrar al cliente.');

        return $this->guardar($turno, $datos, [
            'usuario_id' => null,
            'nombre_contacto' => $nombre,
            'celular_contacto' => $celular,
            'fecha' => now()->toDateString(),
            'hora' => $ahora,
            'estado' => EstadoReserva::Llego,
            'fuera_de_horario' => $fueraDeHorario,
        ]);
    }

    public function delUsuario(Usuario $usuario): Collection
    {
        return $this->reservas->delUsuario($usuario->id);
    }

    public function buscar(string $uuid, ?Usuario $usuario = null): Reserva
    {
        return $this->reservas->buscar($uuid, $usuario?->id)
            ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
    }

    public function cancelar(Usuario $usuario, string $uuid): Reserva
    {
        $reserva = $this->buscar($uuid, $usuario);

        if ($reserva->estado !== EstadoReserva::Confirmada || $reserva->llegada()->isPast()) {
            throw new ErrorDominio(ErrorReserva::NoCancelable);
        }

        $pago = now()->lessThanOrEqualTo($reserva->limiteDevolucion()) ? EstadoPago::Devuelto : EstadoPago::Retenido;

        return $this->aplicarEstado($reserva, EstadoReserva::Cancelada, $pago);
    }

    public function cambiarEstado(string $uuid, EstadoReserva $estado): Reserva
    {
        $reserva = $this->buscar($uuid);

        if (! $reserva->estado->puedePasarA($estado)) {
            throw new ErrorDominio(ErrorReserva::EstadoNoPermitido);
        }

        // Si cancela el restaurante se devuelve; si el cliente no llega, se retiene.
        return $this->aplicarEstado($reserva, $estado, match ($estado) {
            EstadoReserva::Cancelada => EstadoPago::Devuelto,
            EstadoReserva::NoLlego => EstadoPago::Retenido,
            default => null,
        });
    }

    private function aplicarEstado(Reserva $reserva, EstadoReserva $estado, ?EstadoPago $pago): Reserva
    {
        $cambios = ['estado' => $estado];

        if ($pago !== null && $reserva->estado_pago !== null) {
            $cambios['estado_pago'] = $pago;
        }

        if ($estado === EstadoReserva::Cancelada) {
            $cambios['cancelada_en'] = now();
        }

        return $this->reservas->cambiar($reserva, $cambios, $estado->liberaMesas());
    }

    private function validarTamano(DatosReserva $datos): void
    {
        if ($datos->personas() > config('reservas.maximo_personas')) {
            throw new ErrorDominio(ErrorReserva::ExcedeCapacidad);
        }
    }

    private function turnoDeHora(string $hora): Turno
    {
        $intervalo = config('reservas.intervalo_minutos');

        return $this->reservas->turnosActivos()
            ->first(fn (Turno $turno) => in_array($hora, $turno->horas($intervalo), true))
            ?? throw new ErrorDominio(ErrorReserva::FueraDePlazo, 'La hora seleccionada no está disponible.');
    }

    /**
     * El índice único de la base evita ocupar dos veces una mesa; si otra reserva se adelanta,
     * se busca una nueva asignación.
     *
     * @param  array<string, mixed>  $base
     * @param  list<array<string, mixed>>  $lineas
     * @return array{0: Reserva, 1: bool}
     */
    private function guardar(Turno $turno, DatosReserva $datos, array $base, array $lineas = []): array
    {
        $zonaId = $this->inventario->idZona($datos->zonaPreferida);

        for ($intento = 1; $intento <= self::INTENTOS; $intento++) {
            $this->impedirDuplicada($base['usuario_id'], $base['fecha'], $turno->id);

            try {
                return $this->conexion->transaction(function () use ($turno, $datos, $base, $zonaId, $lineas): array {
                    $asignacion = $this->disponibilidad->asignacion($base['fecha'], $turno->id, $datos->personas(), $zonaId)
                        ?? throw new ErrorDominio(ErrorReserva::SinDisponibilidad);

                    $reserva = $this->reservas->crear([
                        ...$base,
                        'codigo' => 'RC-'.Str::upper(Str::random(6)),
                        'turno_id' => $turno->id,
                        'combinacion_id' => $asignacion->combinacionId,
                        'zona_preferida_id' => $zonaId,
                        'adultos' => $datos->adultos,
                        'ninos' => $datos->ninos,
                        'bebes' => $datos->bebes,
                        'ocasion' => $datos->ocasion,
                        'movilidad_reducida' => $datos->movilidadReducida,
                        'alergias' => $datos->alergias,
                        'comentarios' => $datos->comentarios,
                    ], $asignacion->mesaIds, $lineas);

                    return [$reserva, $asignacion->zonaRespetada];
                }, self::REINTENTOS_POR_BLOQUEO);
            } catch (UniqueConstraintViolationException) {
                continue;
            }
        }

        throw new ErrorDominio(ErrorReserva::SinDisponibilidad);
    }

    private function impedirDuplicada(?int $usuarioId, string $fecha, int $turnoId): void
    {
        if ($usuarioId !== null && $this->reservas->tieneReservaActiva($usuarioId, $fecha, $turnoId)) {
            throw new ErrorDominio(ErrorReserva::DuplicadaEnTurno);
        }
    }
}
