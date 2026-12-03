<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Carta\Models\Plato;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Reservas\Models\Reserva;
use App\Modules\Reservas\Models\Turno;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Historial inventado de 90 días para ver los reportes. Se ejecuta a mano y reemplaza el anterior:
 * `php artisan db:seed --class=ReservasDemoSeeder`. Sus códigos empiezan con DEMO- y quedan
 * inactivas, así que no ocupan mesas.
 */
class ReservasDemoSeeder extends Seeder
{
    private const DIAS = 90;

    /** Peso de cada hora de llegada: picos en el almuerzo y la cena. */
    private const HORAS = ['12:00' => 3, '12:30' => 5, '13:00' => 12, '13:30' => 10, '14:00' => 8, '15:00' => 3,
        '16:00' => 2, '17:00' => 2, '18:00' => 3, '19:00' => 7, '19:30' => 8, '20:00' => 11, '20:30' => 6, '21:00' => 3];

    private const PLATOS = ['Lomo saltado' => 22, 'Ají de gallina' => 15, 'Causa limeña' => 12, 'Arroz con pollo' => 10,
        'Seco de res con frejoles' => 9, 'Suspiro a la limeña' => 8, 'Papa a la huancaína' => 7, 'Mazamorra morada' => 5];

    private const ESTADOS = ['completada' => 87, 'cancelada' => 8, 'no_llego' => 5];

    private Collection $turnos;

    private Collection $mesas;

    private Collection $platos;

    private int $numero = 0;

    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        mt_srand(2026);
        $this->turnos = Turno::query()->orderBy('hora_inicio')->get();
        $this->mesas = Mesa::query()->pluck('id');
        $this->platos = Plato::query()->where('precio', '>', 0)->get()->keyBy('nombre');

        DB::transaction(function (): void {
            $this->borrarAnterior();

            for ($atras = self::DIAS; $atras >= 0; $atras--) {
                $this->dia(now()->subDays($atras), $atras);
            }
        });
    }

    private function borrarAnterior(): void
    {
        $ids = Reserva::query()->where('codigo', 'like', 'DEMO-%')->pluck('id');
        DB::table('reserva_mesa')->whereIn('reserva_id', $ids)->delete();
        DB::table('reserva_plato')->whereIn('reserva_id', $ids)->delete();
        Reserva::query()->whereKey($ids)->delete();
    }

    private function dia(Carbon $fecha, int $atras): void
    {
        $base = match (true) {
            $fecha->isSunday() => 15,
            $fecha->isSaturday() => 13,
            $fecha->isFriday() => 11,
            default => 6,
        };
        // La demanda crece cerca de un 50% a lo largo del periodo.
        $cantidad = (int) round($base * (1 + 0.5 * (self::DIAS - $atras) / self::DIAS)) + mt_rand(-1, 2);

        for ($i = 0; $i < $cantidad; $i++) {
            $this->reserva($fecha->toDateString(), $atras === 0);
        }
    }

    private function reserva(string $fecha, bool $esHoy): void
    {
        $hora = $this->alAzar(self::HORAS);
        $turno = $this->turnos->last(fn (Turno $t) => substr($t->hora_inicio, 0, 5) <= $hora) ?? $this->turnos->first();
        $estado = $esHoy ? 'completada' : $this->alAzar(self::ESTADOS);
        $adultos = (int) $this->alAzar([1 => 8, 2 => 38, 3 => 18, 4 => 24, 5 => 7, 6 => 5]);
        $ninos = (int) $this->alAzar([0 => 70, 1 => 20, 2 => 10]);
        $enLinea = mt_rand(1, 100) <= 72;
        $pedido = $enLinea && mt_rand(1, 100) <= 55 ? $this->pedido($adultos + $ninos) : collect();
        $total = $pedido->sum(fn (array $l) => $l['cantidad'] * $l['precio_unitario']);

        $reserva = (new Reserva)->forceFill([
            'codigo' => sprintf('DEMO-%04d', ++$this->numero),
            'nombre_contacto' => 'Cliente de ejemplo',
            // Las reservas en línea necesitan un usuario; se usa el primero.
            'usuario_id' => $enLinea ? DB::table('usuarios')->min('id') : null,
            'fecha' => $fecha,
            'hora' => $hora,
            'turno_id' => $turno->id,
            'adultos' => $adultos,
            'ninos' => $ninos,
            'bebes' => 0,
            'movilidad_reducida' => false,
            'estado' => $estado,
            'activa' => null,
            ...($enLinea ? [
                'total' => $total ?: null,
                'adelanto' => $total ? $total / 2 : config('reservas.adelanto_por_persona') * ($adultos + $ninos),
                'metodo_pago' => $this->alAzar(['yape' => 62, 'tarjeta' => 38]),
                'estado_pago' => ['completada' => 'pagado', 'cancelada' => 'devuelto', 'no_llego' => 'retenido'][$estado],
            ] : []),
        ]);
        $reserva->save();

        DB::table('reserva_mesa')->insert([
            'reserva_id' => $reserva->id,
            'mesa_id' => $this->mesas->random(),
            'fecha' => $fecha,
            'turno_id' => $turno->id,
            'activa' => null,
        ]);
        DB::table('reserva_plato')->insert($pedido->map(fn (array $l) => [...$l, 'reserva_id' => $reserva->id])->all());
    }

    /** @return Collection<int, array<string, mixed>> */
    private function pedido(int $personas): Collection
    {
        $nombres = [];

        for ($i = mt_rand(1, $personas + 1); $i > 0; $i--) {
            $nombres[] = $this->alAzar(self::PLATOS);
        }

        return collect(array_count_values($nombres))
            ->filter(fn (int $cantidad, string $nombre) => $this->platos->has($nombre))
            ->map(fn (int $cantidad, string $nombre) => [
                'plato_id' => $this->platos[$nombre]->id,
                'nombre' => $nombre,
                'cantidad' => $cantidad,
                'precio_unitario' => $this->platos[$nombre]->precio,
            ])->values();
    }

    /** @param array<int|string, int> $pesos */
    private function alAzar(array $pesos): int|string
    {
        $tiro = mt_rand(1, array_sum($pesos));

        foreach ($pesos as $valor => $peso) {
            if (($tiro -= $peso) <= 0) {
                return $valor;
            }
        }

        return array_key_first($pesos);
    }
}
