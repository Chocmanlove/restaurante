<?php

declare(strict_types=1);

namespace App\Modules\Reservas\Models;

use App\Core\Database\ModeloBase;
use App\Modules\Mesas\Models\Mesa;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Table('reservas')]
final class Reserva extends ModeloBase
{
    /** @return BelongsTo<Turno, $this> */
    public function turno(): BelongsTo
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    /** @return BelongsToMany<Mesa, $this> */
    public function mesas(): BelongsToMany
    {
        return $this->belongsToMany(Mesa::class, 'reserva_mesa', 'reserva_id', 'mesa_id');
    }

    /** @return HasMany<ReservaPlato, $this> */
    public function platos(): HasMany
    {
        return $this->hasMany(ReservaPlato::class, 'reserva_id');
    }

    public function llegada(): Carbon
    {
        return Carbon::parse(substr($this->fecha, 0, 10).' '.$this->hora);
    }

    public function limiteDevolucion(): Carbon
    {
        return $this->llegada()->subHours(config('reservas.horas_devolucion'));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'estado' => EstadoReserva::class,
            'movilidad_reducida' => 'boolean',
            'fuera_de_horario' => 'boolean',
            'adultos' => 'integer',
            'ninos' => 'integer',
            'bebes' => 'integer',
            'usuario_id' => 'integer',
            'cancelada_en' => 'datetime',
            'total' => 'float',
            'adelanto' => 'float',
            'estado_pago' => EstadoPago::class,
            'pagado_en' => 'datetime',
        ];
    }
}
