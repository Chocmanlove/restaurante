<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Repositories;

use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

final class ReservaRepository implements ReservaRepositoryInterface
{
    private const RELACIONES = ['turno', 'mesas.zona', 'platos'];

    public function __construct(private readonly ConnectionInterface $conexion) {}

    public function turnosActivos(): Collection
    {
        return Turno::query()->where('activo', true)->orderBy('hora_inicio')->get()->toBase();
    }

    public function mesasOcupadas(string $fecha, int $turnoId): array
    {
        return $this->conexion->table('reserva_mesa')
            ->where('fecha', $fecha)
            ->where('turno_id', $turnoId)
            ->where('activa', 1)
            ->pluck('mesa_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function tieneReservaActiva(int $usuarioId, string $fecha, int $turnoId): bool
    {
        return Reserva::query()
            ->where(['usuario_id' => $usuarioId, 'fecha' => $fecha, 'turno_id' => $turnoId, 'activa' => 1])
            ->exists();
    }

    public function mesaTieneReservasDesde(int $mesaId, string $fecha): bool
    {
        return $this->conexion->table('reserva_mesa')
            ->where('mesa_id', $mesaId)
            ->where('fecha', '>=', $fecha)
            ->where('activa', 1)
            ->exists();
    }

    public function crear(array $datos, array $mesaIds, array $lineas = []): Reserva
    {
        $reserva = Reserva::query()->create([...$datos, 'activa' => 1]);

        $this->conexion->table('reserva_mesa')->insert(array_map(fn (int $mesaId) => [
            'reserva_id' => $reserva->id,
            'mesa_id' => $mesaId,
            'fecha' => $datos['fecha'],
            'turno_id' => $datos['turno_id'],
            'activa' => 1,
        ], $mesaIds));

        $this->conexion->table('reserva_plato')->insert(array_map(
            fn (array $linea) => [...$linea, 'reserva_id' => $reserva->id],
            $lineas,
        ));

        return $reserva->load(self::RELACIONES);
    }

    public function delUsuario(int $usuarioId): Collection
    {
        return Reserva::query()->with(self::RELACIONES)
            ->where('usuario_id', $usuarioId)
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->limit(50)->get()->toBase();
    }

    public function delDia(string $fecha, ?int $turnoId): Collection
    {
        return Reserva::query()->with(self::RELACIONES)
            ->where('fecha', $fecha)
            ->when($turnoId, fn ($consulta) => $consulta->where('turno_id', $turnoId))
            ->orderBy('hora')->get()->toBase();
    }

    public function buscar(string $uuid, ?int $usuarioId = null): ?Reserva
    {
        return Reserva::query()->with(self::RELACIONES)
            ->where('uuid', $uuid)
            ->when($usuarioId !== null, fn ($consulta) => $consulta->where('usuario_id', $usuarioId))
            ->first();
    }

    public function cambiar(Reserva $reserva, array $cambios, bool $liberarMesas): Reserva
    {
        $this->conexion->transaction(function () use ($reserva, $cambios, $liberarMesas): void {
            $reserva->forceFill($liberarMesas ? [...$cambios, 'activa' => null] : $cambios)->save();

            if ($liberarMesas) {
                $this->conexion->table('reserva_mesa')->where('reserva_id', $reserva->id)->update(['activa' => null]);
            }
        });

        return $reserva;
    }

    public function pendientesDeMesa(int $mesaId, string $desde): EloquentCollection
    {
        return Reserva::query()
            ->whereHas('mesas', fn ($mesas) => $mesas->where('mesas.id', $mesaId))
            ->where('fecha', '>=', $desde)
            ->whereIn('estado', ['confirmada', 'llego'])
            ->orderBy('fecha')->orderBy('hora')
            ->get();
    }

    public function moverMesas(Reserva $reserva, array $mesaIds, ?int $combinacionId): Reserva
    {
        $this->conexion->transaction(function () use ($reserva, $mesaIds, $combinacionId): void {
            $this->conexion->table('reserva_mesa')->where('reserva_id', $reserva->id)->delete();
            $this->conexion->table('reserva_mesa')->insert(array_map(fn (int $mesaId) => [
                'reserva_id' => $reserva->id,
                'mesa_id' => $mesaId,
                'fecha' => $reserva->fecha,
                'turno_id' => $reserva->turno_id,
                'activa' => 1,
            ], $mesaIds));
            $reserva->forceFill(['combinacion_id' => $combinacionId])->save();
        });

        return $reserva->load(self::RELACIONES);
    }

    public function delPeriodo(string $desde, string $hasta): Collection
    {
        return Reserva::query()->with(self::RELACIONES)
            ->whereBetween('fecha', [$desde, $hasta])
            ->get()->toBase();
    }

    public function adelantosRetenidos(string $desde, string $hasta): float
    {
        return (float) $this->conexion->table('reservas')
            ->whereBetween('fecha', [$desde, $hasta])
            ->whereIn('estado_pago', ['pagado', 'retenido'])
            ->sum('adelanto');
    }

    public function resumen(string $desde, string $hasta): array
    {
        return $this->conexion->table('reservas')
            ->join('turnos', 'turnos.id', '=', 'reservas.turno_id')
            ->whereBetween('fecha', [$desde, $hasta])
            ->groupBy('reservas.estado', 'turnos.nombre')
            ->orderBy('turnos.nombre')->orderBy('reservas.estado')
            ->selectRaw('reservas.estado, turnos.nombre as turno, count(*) as reservas, sum(adultos + ninos) as personas')
            ->get()
            ->map(fn ($fila) => [
                'estado' => $fila->estado,
                'turno' => $fila->turno,
                'reservas' => (int) $fila->reservas,
                'personas' => (int) $fila->personas,
            ])
            ->all();
    }
}
