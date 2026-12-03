<?php

declare(strict_types=1);

namespace App\Core\Logging;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** Solo se agrega: la API no permite editar ni borrar registros. */
#[Table('auditorias')]
final class Auditoria extends Model
{
    use HasUuids;

    public const CREATED_AT = 'creado_en';

    public const UPDATED_AT = null;

    protected $guarded = [];

    /** @return list<string> */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['detalle' => 'array', 'exitosa' => 'boolean', 'codigo_http' => 'integer', 'creado_en' => 'datetime'];
    }
}
