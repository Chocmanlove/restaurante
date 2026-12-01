<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Models;

use App\Core\Database\ModeloBase;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table('postulaciones')]
final class Postulacion extends ModeloBase {}
