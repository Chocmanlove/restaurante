<?php

declare(strict_types=1);

namespace App\Modules\Administracion\Http\Controllers;

use App\Core\Logging\Auditoria;
use App\Core\Logging\AuditoriaRepository;
use App\Core\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuditoriaController
{
    public function __construct(private readonly AuditoriaRepository $auditorias) {}

    public function listar(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d'],
            'buscar' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $pagina = $this->auditorias->buscar($filtros);

        return ApiResponse::exito([
            'registros' => array_map($this->mapear(...), $pagina->items()),
            'pagina' => $pagina->currentPage(),
            'paginas' => $pagina->lastPage(),
            'total' => $pagina->total(),
        ]);
    }

    /** @return array<string, mixed> */
    private function mapear(Auditoria $registro): array
    {
        return [
            'uuid' => $registro->uuid,
            'fecha' => $registro->creado_en->format('Y-m-d H:i:s'),
            'usuario' => $registro->usuario_nombre,
            'correo' => $registro->usuario_correo,
            'rol' => $registro->rol,
            'accion' => $registro->accion,
            'referencia' => $registro->referencia,
            'exitosa' => $registro->exitosa,
            'detalle' => $registro->detalle,
            'ip' => $registro->ip,
        ];
    }
}
