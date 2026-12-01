<?php

use App\Modules\Administracion\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'rol:administrador'])
    ->get('/admin/reportes/reservas', [ReporteController::class, 'reservas']);
