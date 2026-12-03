<?php

declare(strict_types=1);

namespace App\Modules\Administracion\Services;

use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use App\Modules\Reservas\Models\EstadoPago;
use App\Modules\Reservas\Models\EstadoReserva;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\ReservaPlato;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Indicadores del periodo. Se calculan en PHP para que den igual en SQLite y MySQL. */
final class PanelService
{
    private const PLATOS_EN_RANKING = 8;

    public function __construct(private readonly ReservaRepositoryInterface $reservas) {}

    /** @return array<string, mixed> */
    public function indicadores(string $desde, string $hasta): array
    {
        $todas = $this->reservas->delPeriodo($desde, $hasta);
        // Para personas, horarios y platos no cuentan las canceladas ni las ausencias.
        $vigentes = $todas->reject(fn (Reserva $r) => $r->estado->liberaMesas());

        return [
            'totales' => $this->totales($todas, $vigentes),
            'por_dia' => $this->porDia($vigentes, $desde, $hasta),
            'por_estado' => $this->contar($todas, fn (Reserva $r) => $r->estado->value),
            'por_turno' => $this->contar($vigentes, fn (Reserva $r) => $r->turno->nombre),
            'por_hora' => $this->contar($vigentes->sortBy('hora'), fn (Reserva $r) => substr($r->hora, 0, 2).':00'),
            'por_zona' => $this->contar($vigentes, fn (Reserva $r) => $r->mesas->first()?->zona->nombre ?? 'Sin zona'),
            'por_origen' => $this->contar($vigentes, fn (Reserva $r) => $r->usuario_id === null ? 'Sin reserva previa' : 'Reserva en línea'),
            'por_medio_pago' => $this->contar($todas->whereNotNull('metodo_pago'), fn (Reserva $r) => ucfirst($r->metodo_pago)),
            'platos' => $this->platos($vigentes),
        ];
    }

    /** @return array<string, int|float> */
    private function totales(Collection $todas, Collection $vigentes): array
    {
        $personas = $vigentes->sum(fn (Reserva $r) => $r->adultos + $r->ninos);
        $adelantos = fn (EstadoPago ...$estados) => round(
            $todas->filter(fn (Reserva $r) => in_array($r->estado_pago, $estados, true))->sum('adelanto'), 2,
        );
        $porcentaje = fn (EstadoReserva $estado) => $todas->isEmpty()
            ? 0
            : round($todas->where('estado', $estado)->count() * 100 / $todas->count(), 1);

        return [
            'reservas' => $todas->count(),
            'personas' => $personas,
            'personas_por_reserva' => $vigentes->isEmpty() ? 0 : round($personas / $vigentes->count(), 1),
            'adelantos_cobrados' => $adelantos(EstadoPago::Pagado, EstadoPago::Retenido),
            'adelantos_devueltos' => $adelantos(EstadoPago::Devuelto),
            'consumo_anticipado' => round($vigentes->sum('total'), 2),
            'porcentaje_cancelacion' => $porcentaje(EstadoReserva::Cancelada),
            'porcentaje_ausencia' => $porcentaje(EstadoReserva::NoLlego),
        ];
    }

    /** @return list<array{etiqueta: string, valor: int}> incluye los días sin reservas */
    private function porDia(Collection $vigentes, string $desde, string $hasta): array
    {
        $porFecha = $vigentes->countBy(fn (Reserva $r) => substr($r->fecha, 0, 10));
        $dias = [];

        for ($dia = Carbon::parse($desde); $dia->lte(Carbon::parse($hasta)); $dia->addDay()) {
            $dias[] = ['etiqueta' => $dia->toDateString(), 'valor' => $porFecha->get($dia->toDateString(), 0)];
        }

        return $dias;
    }

    /** @return list<array{etiqueta: string, valor: int}> */
    private function contar(Collection $reservas, callable $clave): array
    {
        return $reservas->countBy($clave)
            ->map(fn (int $valor, string $etiqueta) => ['etiqueta' => $etiqueta, 'valor' => $valor])
            ->values()->all();
    }

    /** @return list<array{nombre: string, cantidad: int, importe: float}> */
    private function platos(Collection $vigentes): array
    {
        return $vigentes->flatMap(fn (Reserva $r) => $r->platos)
            ->groupBy('nombre')
            ->map(fn (Collection $lineas, string $nombre) => [
                'nombre' => $nombre,
                'cantidad' => $lineas->sum('cantidad'),
                'importe' => round($lineas->sum(fn (ReservaPlato $p) => $p->cantidad * $p->precio_unitario), 2),
            ])
            ->sortByDesc('cantidad')->take(self::PLATOS_EN_RANKING)->values()->all();
    }
}
