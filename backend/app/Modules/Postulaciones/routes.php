<?php

use App\Modules\Postulaciones\Http\Controllers\PostulacionController;
use Illuminate\Support\Facades\Route;

Route::controller(PostulacionController::class)->group(function (): void {
    Route::post('/postulaciones', 'crear')->middleware('throttle:postulaciones');

    Route::middleware(['auth:sanctum', 'rol:administrador'])
        ->prefix('admin/postulaciones')
        ->group(function (): void {
            Route::get('/', 'listar');
            Route::get('/{uuid}/cv', 'descargar');
            Route::delete('/{uuid}', 'eliminar');
        });
});
