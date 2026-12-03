<?php

declare(strict_types=1);

namespace App\Core\Logging;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\ConnectionInterface;

final class AuditoriaRepository
{
    /** Segmento de la ruta → [tabla, columna que identifica la fila]. */
    private const REFERENCIAS = [
        'usuarios' => ['usuarios', 'correo'], 'platos' => ['platos', 'nombre'],
        'categorias-platos' => ['categorias_platos', 'nombre'], 'mesas' => ['mesas', 'numero'],
        'combinaciones' => ['combinaciones', 'nombre'], 'zonas' => ['zonas', 'nombre'],
        'turnos' => ['turnos', 'nombre'], 'reservas' => ['reservas', 'codigo'],
        'postulaciones' => ['postulaciones', 'apellido'],
    ];

    public function __construct(private readonly ConnectionInterface $conexion) {}

    public function referencia(string $segmento, string $uuid): ?string
    {
        [$tabla, $columna] = self::REFERENCIAS[$segmento] ?? [null, null];

        return $tabla === null ? null : $this->conexion->table($tabla)->where('uuid', $uuid)->value($columna);
    }

    /** @param array<string, mixed> $datos */
    public function registrar(array $datos): void
    {
        Auditoria::query()->create($datos);
    }

    /** @param array<string, ?string> $filtros */
    public function buscar(array $filtros): LengthAwarePaginator
    {
        return Auditoria::query()
            ->when($filtros['desde'] ?? null, fn ($q, $desde) => $q->where('creado_en', '>=', "{$desde} 00:00:00"))
            ->when($filtros['hasta'] ?? null, fn ($q, $hasta) => $q->where('creado_en', '<=', "{$hasta} 23:59:59"))
            ->when($filtros['buscar'] ?? null, fn ($q, $texto) => $q->where(fn ($o) => $o
                ->where('usuario_nombre', 'like', "%{$texto}%")
                ->orWhere('usuario_correo', 'like', "%{$texto}%")
                ->orWhere('accion', 'like', "%{$texto}%")
                ->orWhere('referencia', 'like', "%{$texto}%")))
            ->orderByDesc('id')
            ->paginate(25);
    }
}
