<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Reservas\Admin\TurnoRecurso;
use App\Modules\Reservas\Http\Controllers\RecepcionController;
use App\Modules\Reservas\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/disponibilidad', [ReservaController::class, 'disponibilidad']);

Route::middleware(['auth:sanctum', 'rol:cliente'])->controller(ReservaController::class)->group(function (): void {
    Route::get('/reservas', 'listar');
    Route::post('/reservas', 'crear');
    Route::get('/reservas/{uuid}', 'ver');
    Route::post('/reservas/{uuid}/cancelacion', 'cancelar');
});

Route::middleware(['auth:sanctum', 'rol:recepcion,administrador'])
    ->prefix('recepcion')
    ->controller(RecepcionController::class)
    ->group(function (): void {
        Route::get('/turnos', 'turnos');
        Route::get('/reservas', 'listar');
        Route::post('/reservas', 'registrar');
        Route::patch('/reservas/{uuid}/estado', 'cambiarEstado');
        Route::get('/plano', 'plano');
    });

RutasCrud::registrar('turnos', TurnoRecurso::class);
