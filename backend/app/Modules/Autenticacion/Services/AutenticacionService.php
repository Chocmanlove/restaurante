<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Services;

use App\Core\Errors\ErrorDominio;
use App\Modules\Autenticacion\Errors\ErrorAutenticacion;
use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Autenticacion\Repositories\UsuarioRepository;
use Illuminate\Contracts\Auth\Factory as Autenticador;
use Illuminate\Contracts\Auth\PasswordBroker;

final class AutenticacionService
{
    public function __construct(
        private readonly UsuarioRepository $usuarios,
        private readonly Autenticador $autenticador,
        private readonly PasswordBroker $contrasenas,
    ) {}

    /** @param array<string, string> $datos */
    public function registrar(array $datos): Usuario
    {
        $usuario = $this->usuarios->crear([...$datos, 'rol' => Rol::Cliente]);
        $this->autenticador->guard('web')->login($usuario);

        return $usuario;
    }

    public function iniciarSesion(string $correo, string $contrasena): Usuario
    {
        $sesion = $this->autenticador->guard('web');

        if (! $sesion->attempt(['correo' => $correo, 'password' => $contrasena])) {
            throw new ErrorDominio(ErrorAutenticacion::CredencialesInvalidas);
        }

        return $sesion->user();
    }

    public function cerrarSesion(): void
    {
        $this->autenticador->guard('web')->logout();
    }

    /** @param array<string, string> $datos */
    public function actualizarPerfil(Usuario $usuario, array $datos): Usuario
    {
        return $this->usuarios->actualizar($usuario, $datos);
    }

    /** No revela si el correo existe. */
    public function enviarEnlace(string $correo): void
    {
        $this->contrasenas->sendResetLink(['correo' => $correo]);
    }

    /** @param array<string, string> $datos */
    public function restablecer(array $datos): void
    {
        $resultado = $this->contrasenas->reset(
            ['correo' => $datos['correo'], 'token' => $datos['token'], 'password' => $datos['contrasena']],
            fn (Usuario $usuario, string $nueva) => $this->usuarios->actualizar($usuario, ['contrasena' => $nueva]),
        );

        if ($resultado !== PasswordBroker::PASSWORD_RESET) {
            throw new ErrorDominio(ErrorAutenticacion::EnlaceInvalido);
        }
    }
}
