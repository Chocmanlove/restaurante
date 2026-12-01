<?php

declare(strict_types=1);

namespace App\Core\Crud;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Model;

final class CrudService
{
    public function __construct(
        private readonly CrudRepository $repositorio,
        private readonly ConnectionInterface $conexion,
    ) {}

    /** @return list<array<string, mixed>> */
    public function listar(RecursoCrud $recurso): array
    {
        return $this->repositorio->listar($recurso)->map($recurso->mapear(...))->values()->all();
    }

    public function buscar(RecursoCrud $recurso, string $uuid): Model
    {
        return $this->repositorio->buscar($recurso, $uuid)
            ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
    }

    /**
     * @param  array<string, mixed>  $datos
     * @return array<string, mixed>
     */
    public function guardar(RecursoCrud $recurso, Model $modelo, array $datos): array
    {
        $this->conexion->transaction(fn () => $recurso->guardar($modelo, $datos));

        return $recurso->mapear($modelo->refresh()->load($recurso->relaciones()));
    }

    public function desactivar(RecursoCrud $recurso, string $uuid): void
    {
        $recurso->desactivar($this->buscar($recurso, $uuid));
    }
}
