<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use Illuminate\Database\Seeder;

/** Cuentas de prueba solo en desarrollo; la contraseña sale de `.env`. */
class PersonalSeeder extends Seeder
{
    public function run(): void
    {
        $contrasena = config('semillas.contrasena');

        if (! app()->environment('local') || blank($contrasena)) {
            return;
        }

        $cuentas = [
            ['admin@rinconcriollo.test', 'Administrador', Rol::Administrador],
            ['recepcion@rinconcriollo.test', 'Recepción', Rol::Recepcion],
        ];

        foreach ($cuentas as [$correo, $nombre, $rol]) {
            Usuario::query()->firstOrCreate(
                ['correo' => $correo],
                ['nombre' => $nombre, 'celular' => '000000000', 'contrasena' => $contrasena, 'rol' => $rol],
            );
        }
    }
}
