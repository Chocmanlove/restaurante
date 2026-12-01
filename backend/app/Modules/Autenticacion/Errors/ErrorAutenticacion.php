<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Errors;

use App\Core\Errors\Categoria;
use App\Core\Errors\CodigoError;

enum ErrorAutenticacion: string implements CodigoError
{
    case CredencialesInvalidas = 'CREDENCIALES_INVALIDAS';
    case EnlaceInvalido = 'ENLACE_INVALIDO';

    public function codigo(): string
    {
        return $this->value;
    }

    public function categoria(): Categoria
    {
        return match ($this) {
            self::CredencialesInvalidas => Categoria::NoAutenticado,
            self::EnlaceInvalido => Categoria::Invalido,
        };
    }

    public function mensaje(): string
    {
        return match ($this) {
            self::CredencialesInvalidas => 'El correo o la contraseña no son correctos.',
            self::EnlaceInvalido => 'El enlace no es válido o ya venció.',
        };
    }
}
