<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Http\Controllers;

use App\Core\Responses\ApiResponse;
use App\Modules\Autenticacion\Http\Requests\RegistroRequest;
use App\Modules\Autenticacion\Mappers\UsuarioMapper;
use App\Modules\Autenticacion\Services\AutenticacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AutenticacionController
{
    public function __construct(private readonly AutenticacionService $servicio) {}

    public function registrar(RegistroRequest $request): JsonResponse
    {
        $usuario = $this->servicio->registrar($request->safe()->only(['nombre', 'correo', 'celular', 'contrasena']));
        $this->renovarSesion($request);

        return ApiResponse::exito(UsuarioMapper::aRespuesta($usuario), 201);
    }

    public function iniciarSesion(Request $request): JsonResponse
    {
        $datos = $request->validate(['correo' => ['required', 'email'], 'contrasena' => ['required', 'string']]);
        $usuario = $this->servicio->iniciarSesion($datos['correo'], $datos['contrasena']);
        $this->renovarSesion($request);

        return ApiResponse::exito(UsuarioMapper::aRespuesta($usuario));
    }

    public function cerrarSesion(Request $request): JsonResponse
    {
        $this->servicio->cerrarSesion();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return ApiResponse::exito(mensaje: 'Sesión cerrada.');
    }

    public function perfil(Request $request): JsonResponse
    {
        return ApiResponse::exito(UsuarioMapper::aRespuesta($request->user()));
    }

    public function actualizarPerfil(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'celular' => ['required', 'string', 'regex:/^[0-9+ ]{6,20}$/'],
        ]);
        $usuario = $this->servicio->actualizarPerfil($request->user(), $datos);

        return ApiResponse::exito(UsuarioMapper::aRespuesta($usuario));
    }

    public function recuperar(Request $request): JsonResponse
    {
        $datos = $request->validate(['correo' => ['required', 'email']]);
        $this->servicio->enviarEnlace($datos['correo']);

        return ApiResponse::exito(mensaje: 'Si el correo está registrado, recibirás un enlace.');
    }

    public function restablecer(Request $request): JsonResponse
    {
        $this->servicio->restablecer($request->validate([
            'correo' => ['required', 'email'],
            'token' => ['required', 'string'],
            'contrasena' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]));

        return ApiResponse::exito(mensaje: 'Contraseña actualizada.');
    }

    private function renovarSesion(Request $request): void
    {
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }
    }
}
