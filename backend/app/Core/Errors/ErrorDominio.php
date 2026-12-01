<?php

declare(strict_types=1);

namespace App\Core\Errors;

use RuntimeException;

final class ErrorDominio extends RuntimeException
{
    public function __construct(public readonly CodigoError $error, ?string $mensaje = null)
    {
        parent::__construct($mensaje ?? $error->mensaje());
    }
}
