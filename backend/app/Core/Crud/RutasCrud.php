<?php

declare(strict_types=1);

namespace App\Core\Crud;

use Illuminate\Support\Facades\Route;

final class RutasCrud
{
    /** @param class-string<RecursoCrud> $recurso */
    public static function registrar(string $ruta, string $recurso): void
    {
        Route::middleware(['auth:sanctum', 'rol:administrador'])
            ->prefix("admin/{$ruta}")
            ->group(function () use ($recurso): void {
                Route::get('/', [CrudController::class, 'listar'])->defaults('recurso', $recurso);
                Route::post('/', [CrudController::class, 'crear'])->defaults('recurso', $recurso);
                Route::get('/{uuid}', [CrudController::class, 'ver'])->defaults('recurso', $recurso);
                Route::put('/{uuid}', [CrudController::class, 'actualizar'])->defaults('recurso', $recurso);
                Route::delete('/{uuid}', [CrudController::class, 'desactivar'])->defaults('recurso', $recurso);
            });
    }
}
