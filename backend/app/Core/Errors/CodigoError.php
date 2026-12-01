<?php

declare(strict_types=1);

namespace App\Core\Errors;

interface CodigoError
{
    public function codigo(): string;

    public function categoria(): Categoria;

    public function mensaje(): string;
}
