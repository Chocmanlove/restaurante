<?php

declare(strict_types=1);

namespace App\Core\Http\Middleware;

use App\Core\Logging\AuditoriaRepository;
use App\Core\Logging\CatalogoAcciones;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class RegistraAuditoria
{
    /** Nunca se guardan claves ni datos de pago. */
    private const SECRETOS = ['contrasena', 'contrasena_confirmation', 'token', 'pago', '_token'];

    public function __construct(private readonly AuditoriaRepository $auditorias) {}

    public function handle(Request $request, Closure $next): Response
    {
        $ruta = $request->route()?->uri() ?? $request->path();
        $accion = CatalogoAcciones::describir($request->method(), $ruta);

        if ($accion === null) {
            return $next($request);
        }

        // Antes de ejecutar: al cerrar sesión o eliminar, luego ya no se podría saber.
        $usuario = $request->user();
        $referencia = $this->referenciaPrevia($request, $ruta);
        $respuesta = $next($request);

        try {
            $usuario ??= $request->user();
            $this->auditorias->registrar([
                'usuario_id' => $usuario?->id,
                'usuario_nombre' => $usuario?->nombre,
                'usuario_correo' => $usuario?->correo ?? $this->texto($request->input('correo')),
                'rol' => $usuario?->rol->value,
                'accion' => $accion,
                'referencia' => $referencia ?? $this->referenciaDeRespuesta($respuesta),
                'exitosa' => $respuesta->getStatusCode() < 400,
                'codigo_http' => $respuesta->getStatusCode(),
                'detalle' => $this->detalle($request) ?: null,
                'ip' => $request->ip(),
            ]);
        } catch (Throwable $error) {
            // Un fallo al auditar no debe deshacer lo que el usuario ya hizo.
            report($error);
        }

        return $respuesta;
    }

    private function referenciaPrevia(Request $request, string $ruta): ?string
    {
        $uuid = $request->route('uuid');

        if (! is_string($uuid)) {
            return $this->texto($request->route('clave'));
        }

        preg_match('#([a-z-]+)/\{uuid\}#', $ruta, $partes);

        return $this->auditorias->referencia($partes[1] ?? '', $uuid);
    }

    private function referenciaDeRespuesta(Response $respuesta): ?string
    {
        $datos = $respuesta instanceof JsonResponse ? ($respuesta->getData(true)['datos'] ?? null) : null;

        if (! is_array($datos)) {
            return null;
        }

        return $this->texto($datos['codigo'] ?? $datos['numero'] ?? $datos['correo'] ?? $datos['nombre'] ?? null);
    }

    /** @return array<string, mixed> */
    private function detalle(Request $request): array
    {
        $enviado = $request->except(self::SECRETOS);

        return array_map(fn (mixed $valor) => match (true) {
            $valor instanceof UploadedFile => 'archivo adjunto',
            is_string($valor) => mb_substr($valor, 0, 200),
            default => $valor,
        }, $enviado);
    }

    private function texto(mixed $valor): ?string
    {
        return is_string($valor) || is_int($valor) ? mb_substr((string) $valor, 0, 150) : null;
    }
}
