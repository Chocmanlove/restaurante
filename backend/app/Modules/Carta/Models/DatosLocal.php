<?php

declare(strict_types=1);

namespace App\Modules\Carta\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;

/** Una sola fila con los datos de contacto del restaurante. */
#[Table('datos_local')]
final class DatosLocal extends ModeloBase {}
