<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Repositories;

use App\Modules\Autenticacion\Models\Usuario;

class UsuarioRepository
{
    /** @param array<string, mixed> $datos */
    public function crear(array $datos): Usuario
    {
        return Usuario::query()->create($datos);
    }

    /** @param array<string, mixed> $datos */
    public function actualizar(Usuario $usuario, array $datos): Usuario
    {
        $usuario->fill($datos)->save();

        return $usuario;
    }
}
