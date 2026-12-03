<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Reservas\Admin\TurnoRecurso;
use App\Modules\Reservas\Http\Controllers\AjusteReservaController;
use App\Modules\Reservas\Http\Controllers\AveriaController;
use App\Modules\Reservas\Http\Controllers\RecepcionController;
use App\Modules\Reservas\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/ajustes-reserva', [AjusteReservaController::class, 'ver']);
Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->put('/admin/ajustes-reserva', [AjusteReservaController::class, 'actualizar']);

Route::get('/disponibilidad', [ReservaController::class, 'disponibilidad']);
Route::get('/disponibilidad/mapa', [ReservaController::class, 'mapa']);

Route::middleware(['auth:sanctum', 'rol:cliente'])->controller(ReservaController::class)->group(function (): void {
    Route::get('/reservas', 'listar');
    Route::post('/reservas', 'crear');
    Route::get('/reservas/{uuid}', 'ver');
    Route::post('/reservas/{uuid}/cancelacion', 'cancelar');
});

Route::middleware(['auth:sanctum', 'rol:mesero,administrador'])
    ->prefix('recepcion')
    ->controller(RecepcionController::class)
    ->group(function (): void {
        Route::get('/turnos', 'turnos');
        Route::get('/reservas', 'listar');
        Route::post('/reservas', 'registrar');
        Route::patch('/reservas/{uuid}/estado', 'cambiarEstado');
        Route::get('/plano', 'plano');
        Route::get('/mapa', 'mapa');
        Route::get('/reservas/{uuid}/destinos', 'destinos');
        Route::post('/reservas/{uuid}/mesa', 'cambiarMesa');
    });

Route::middleware(['auth:sanctum', 'rol:mesero,cocinero,administrador'])
    ->prefix('operacion/mesas')
    ->controller(AveriaController::class)
    ->group(function (): void {
        Route::get('/', 'listar');
        Route::patch('/{uuid}/averia', 'cambiar');
    });

Route::middleware(['auth:sanctum', 'rol:cocinero,administrador'])
    ->get('/cocina/pedidos', [RecepcionController::class, 'pedidos']);

RutasCrud::registrar('turnos', TurnoRecurso::class);
