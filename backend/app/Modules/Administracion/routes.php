<?php

use App\Modules\Administracion\Http\Controllers\AuditoriaController;
use App\Modules\Administracion\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->controller(ReporteController::class)
    ->group(function (): void {
        Route::get('/admin/reportes/reservas', 'reservas');
        Route::get('/admin/reportes/adelantos', 'adelantos');
        Route::get('/admin/reportes/panel', 'panel');
    });

Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->get('/admin/auditorias', [AuditoriaController::class, 'listar']);
