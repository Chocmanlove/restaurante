<?php

declare(strict_types=1);

namespace App\Core\Errors;

enum ErrorGeneral: string implements CodigoError
{
    case NoEncontrado = 'NO_ENCONTRADO';
    case SinPermiso = 'SIN_PERMISO';
    case RecursoEnUso = 'RECURSO_EN_USO';

    public function codigo(): string
    {
        return $this->value;
    }

    public function categoria(): Categoria
    {
        return match ($this) {
            self::NoEncontrado => Categoria::NoEncontrado,
            self::SinPermiso => Categoria::Prohibido,
            self::RecursoEnUso => Categoria::Conflicto,
        };
    }

    public function mensaje(): string
    {
        return match ($this) {
            self::NoEncontrado => 'No se encontró lo que buscas.',
            self::SinPermiso => 'No tienes permiso para realizar esta acción.',
            self::RecursoEnUso => 'No se puede desactivar porque está en uso.',
        };
    }
}
