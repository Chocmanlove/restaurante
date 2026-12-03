<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Carta\Admin\CategoriaPlatoRecurso;
use App\Modules\Carta\Admin\PlatoRecurso;
use App\Modules\Carta\Http\Controllers\CartaController;
use App\Modules\Carta\Http\Controllers\DatosLocalController;
use App\Modules\Carta\Http\Controllers\ImagenController;
use Illuminate\Support\Facades\Route;

Route::get('/carta', [CartaController::class, 'ver']);
Route::get('/datos-local', [DatosLocalController::class, 'ver']);
Route::get('/imagenes-sitio', [ImagenController::class, 'delSitio']);
Route::get('/imagenes/{nombre}', [ImagenController::class, 'ver'])->where('nombre', '[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)');

Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->prefix('admin')
    ->controller(ImagenController::class)
    ->group(function (): void {
        Route::post('/platos/{uuid}/imagen', 'deUnPlato');
        Route::post('/imagenes-sitio/{clave}', 'deUnaSeccion');
    });

Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->put('/admin/datos-local', [DatosLocalController::class, 'actualizar']);

RutasCrud::registrar('categorias-platos', CategoriaPlatoRecurso::class);
RutasCrud::registrar('platos', PlatoRecurso::class);
