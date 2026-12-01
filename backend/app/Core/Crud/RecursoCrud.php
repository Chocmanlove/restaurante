<?php

declare(strict_types=1);

namespace App\Core\Crud;

use Illuminate\Database\Eloquent\Model;

/** Describe cómo se administra una tabla: cada módulo declara sus recursos. */
interface RecursoCrud
{
    /** @return class-string<Model> */
    public function modelo(): string;

    /** @return list<string> */
    public function relaciones(): array;

    /** @return array<string, mixed> */
    public function reglas(?Model $actual): array;

    /** @param array<string, mixed> $datos */
    public function guardar(Model $modelo, array $datos): void;

    /** @return array<string, mixed> */
    public function mapear(Model $modelo): array;

    public function desactivar(Model $modelo): void;
}
