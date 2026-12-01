<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Autenticacion\Notifications\RestablecerContrasena;
use Database\Seeders\CartaSeeder;
use Database\Seeders\SalonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

final class AutenticacionYAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_registro_crea_un_cliente_y_no_expone_la_contrasena(): void
    {
        $this->postJson('/v1/registro', [
            'nombre' => 'Cliente', 'correo' => 'cliente@example.test', 'celular' => '900000000',
            'contrasena' => 'secreta123', 'contrasena_confirmation' => 'secreta123', 'rol' => 'administrador',
        ])->assertCreated()
            ->assertJsonPath('datos.rol', 'cliente')
            ->assertJsonMissingPath('datos.contrasena');

        $this->assertAuthenticated('web');
    }

    public function test_inicio_de_sesion(): void
    {
        $usuario = Usuario::factory()->create();

        $this->postJson('/v1/sesion', ['correo' => $usuario->correo, 'contrasena' => 'incorrecta'])
            ->assertUnauthorized()->assertJsonPath('codigo', 'CREDENCIALES_INVALIDAS');
        $this->postJson('/v1/sesion', ['correo' => $usuario->correo, 'contrasena' => 'clave-de-prueba'])
            ->assertOk()->assertJsonPath('datos.correo', $usuario->correo);
    }

    public function test_los_errores_de_validacion_estan_en_espanol(): void
    {
        $this->postJson('/v1/registro', [])
            ->assertUnprocessable()
            ->assertJsonPath('codigo', 'DATOS_INVALIDOS')
            ->assertJsonPath('errores.correo.0', 'El campo correo es obligatorio.');
    }

    public function test_recuperar_y_restablecer_la_contrasena(): void
    {
        Notification::fake();
        $usuario = Usuario::factory()->create();

        $this->postJson('/v1/contrasena/recuperar', ['correo' => $usuario->correo])->assertOk();

        $token = '';
        Notification::assertSentTo($usuario, RestablecerContrasena::class, function ($aviso) use (&$token) {
            $token = $aviso->token;

            return true;
        });

        $this->postJson('/v1/contrasena/restablecer', [
            'correo' => $usuario->correo, 'token' => $token,
            'contrasena' => 'nueva-clave-1', 'contrasena_confirmation' => 'nueva-clave-1',
        ])->assertOk();
        $this->postJson('/v1/sesion', ['correo' => $usuario->correo, 'contrasena' => 'nueva-clave-1'])->assertOk();
    }

    public function test_la_carta_publica_agrupa_los_platos(): void
    {
        $this->seed(CartaSeeder::class);

        $this->getJson('/v1/carta')->assertOk()
            ->assertJsonCount(3, 'datos')
            ->assertJsonPath('datos.0.nombre', 'Entradas')
            ->assertJsonPath('datos.0.platos.0.precio', null);
    }

    public function test_el_administrador_gestiona_mesas_y_uniones(): void
    {
        $this->seed(SalonSeeder::class);
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Administrador]));
        $zona = $this->getJson('/v1/zonas')->json('datos.0.uuid');

        $mesa = $this->postJson('/v1/admin/mesas', ['zona_uuid' => $zona, 'numero' => 'M9', 'sillas' => 4])
            ->assertCreated()->json('datos.uuid');
        $this->putJson("/v1/admin/mesas/{$mesa}", ['zona_uuid' => $zona, 'numero' => 'M9', 'sillas' => 2])
            ->assertOk()->assertJsonPath('datos.sillas', 2);
        $this->postJson('/v1/admin/combinaciones', ['nombre' => 'x', 'capacidad' => 30, 'mesas' => [$mesa, $this->getJson('/v1/admin/mesas')->json('datos.0.uuid')]])
            ->assertUnprocessable();
        $this->deleteJson("/v1/admin/mesas/{$mesa}")->assertOk();

        foreach (['zonas', 'combinaciones', 'turnos', 'categorias-platos', 'platos', 'usuarios'] as $recurso) {
            $this->getJson("/v1/admin/{$recurso}")->assertOk();
        }

        $this->getJson('/v1/admin/reportes/reservas?desde=2026-12-01&hasta=2026-12-31')->assertOk();
    }
}
