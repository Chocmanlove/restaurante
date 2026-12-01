<?php

declare(strict_types=1);

namespace App\Modules\Mesas\Admin;

use App\Core\Crud\RecursoCrud;
use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Mesas\Mappers\MesaMapper;
use App\Modules\Mesas\Models\Mesa;
use App\Modules\Mesas\Models\Zona;
use App\Modules\Reservas\Contracts\ReservaRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

final class MesaRecurso implements RecursoCrud
{
    public function __construct(private readonly ReservaRepositoryInterface $reservas) {}

    public function modelo(): string
    {
        return Mesa::class;
    }

    public function relaciones(): array
    {
        return ['zona'];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'zona_uuid' => ['required', 'exists:zonas,uuid'],
            'numero' => ['required', 'string', 'max:10', Rule::unique('mesas', 'numero')->ignore($actual?->id)],
            'sillas' => ['required', 'integer', 'between:1,20'],
            'posicion_x' => ['sometimes', 'integer', 'between:0,1000'],
            'posicion_y' => ['sometimes', 'integer', 'between:0,1000'],
            'activa' => ['sometimes', 'boolean'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        $datos['zona_id'] = Zona::query()->where('uuid', $datos['zona_uuid'])->value('id');
        unset($datos['zona_uuid']);
        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return MesaMapper::aRespuesta($modelo);
    }

    public function desactivar(Model $modelo): void
    {
        if ($this->reservas->mesaTieneReservasDesde($modelo->id, now()->toDateString())) {
            throw new ErrorDominio(ErrorGeneral::RecursoEnUso, 'La mesa tiene reservas pendientes.');
        }

        $modelo->update(['activa' => false]);
    }
}
