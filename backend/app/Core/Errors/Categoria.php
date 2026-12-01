<?php

declare(strict_types=1);

namespace App\Core\Errors;

enum Categoria
{
    case Invalido;
    case NoAutenticado;
    case Prohibido;
    case NoEncontrado;
    case Conflicto;
}
