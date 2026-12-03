<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Core\Logging\Auditoria;
use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuditoriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_quien_hizo_cada_cambio_sin_guardar_contrasenas(): void
    {
        $admin = Usuario::factory()->create(['rol' => Rol::Administrador]);
        $this->actingAs($admin);

        $zona = $this->postJson('/v1/admin/zonas', ['nombre' => 'Patio'])->assertCreated()->json('datos.uuid');
        $this->deleteJson("/v1/admin/zonas/{$zona}")->assertOk();
        $this->getJson('/v1/admin/zonas')->assertOk();
        $this->postJson('/v1/admin/usuarios', [
            'nombre' => 'Nuevo', 'correo' => 'nuevo@prueba.test', 'celular' => '900000000',
            'rol' => 'mesero', 'contrasena' => 'super-secreta-1',
        ])->assertCreated();

        $this->assertSame(
            ['Creación de zona', 'Desactivación de zona', 'Creación de usuario'],
            Auditoria::query()->orderBy('id')->pluck('accion')->all(),
        );
        $this->assertSame(['Patio', 'Patio'], Auditoria::query()->orderBy('id')->limit(2)->pluck('referencia')->all());
        $this->assertSame($admin->correo, Auditoria::query()->value('usuario_correo'));
        $this->assertStringNotContainsString('super-secreta-1', (string) Auditoria::query()->get()->toJson());

        $this->getJson('/v1/admin/auditorias?buscar=zona')->assertOk()->assertJsonPath('datos.total', 2);
    }

    public function test_registra_los_ingresos_fallidos_y_solo_la_ve_el_administrador(): void
    {
        $this->postJson('/v1/sesion', ['correo' => 'intruso@prueba.test', 'contrasena' => 'mala'])->assertUnauthorized();

        $registro = Auditoria::query()->firstOrFail();
        $this->assertFalse($registro->exitosa);
        $this->assertSame('intruso@prueba.test', $registro->usuario_correo);
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Mesero]))
            ->getJson('/v1/admin/auditorias')->assertForbidden();
    }
}
