<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Autenticacion\Admin\UsuarioRecurso;
use App\Modules\Autenticacion\Http\Controllers\AutenticacionController;
use Illuminate\Support\Facades\Route;

Route::controller(AutenticacionController::class)->group(function (): void {
    Route::middleware('throttle:acceso')->group(function (): void {
        Route::post('/registro', 'registrar');
        Route::post('/sesion', 'iniciarSesion');
        Route::post('/contrasena/recuperar', 'recuperar');
        Route::post('/contrasena/restablecer', 'restablecer');
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::delete('/sesion', 'cerrarSesion');
        Route::get('/perfil', 'perfil');
        Route::put('/perfil', 'actualizarPerfil');
    });
});

RutasCrud::registrar('usuarios', UsuarioRecurso::class);
