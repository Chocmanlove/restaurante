<?php

use App\Core\Crud\RutasCrud;
use App\Modules\Mesas\Admin\CombinacionRecurso;
use App\Modules\Mesas\Admin\MesaRecurso;
use App\Modules\Mesas\Admin\ZonaRecurso;
use App\Modules\Mesas\Http\Controllers\ZonaController;
use Illuminate\Support\Facades\Route;

Route::get('/zonas', [ZonaController::class, 'listar']);

RutasCrud::registrar('zonas', ZonaRecurso::class);
RutasCrud::registrar('mesas', MesaRecurso::class);
RutasCrud::registrar('combinaciones', CombinacionRecurso::class);
