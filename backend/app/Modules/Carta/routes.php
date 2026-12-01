<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Carta\Admin\CategoriaPlatoRecurso;
use App\Modules\Carta\Admin\PlatoRecurso;
use App\Modules\Carta\Http\Controllers\CartaController;
use Illuminate\Support\Facades\Route;

Route::get('/carta', [CartaController::class, 'ver']);

RutasCrud::registrar('categorias-platos', CategoriaPlatoRecurso::class);
RutasCrud::registrar('platos', PlatoRecurso::class);
