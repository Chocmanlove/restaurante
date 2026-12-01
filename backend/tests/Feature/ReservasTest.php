<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Mesas\Models\Mesa;
use Database\Seeders\SalonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ReservasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-01 09:00:00');
        $this->seed(SalonSeeder::class);
    }

    /** @return array<string, mixed> */
    private function pedido(array $cambios = []): array
    {
        return ['fecha' => '2026-12-05', 'hora' => '13:00', 'adultos' => 6, 'ninos' => 2, ...$cambios];
    }

    private function cliente(): Usuario
    {
        return Usuario::factory()->create();
    }

    public function test_reservar_exige_iniciar_sesion(): void
    {
        $this->postJson('/v1/reservas', $this->pedido())
            ->assertUnauthorized()
            ->assertJsonPath('codigo', 'NO_AUTENTICADO');
    }

    public function test_un_grupo_grande_une_mesas(): void
    {
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())
            ->assertCreated()
            ->assertJsonPath('datos.mesas', ['M7', 'M8'])
            ->assertJsonPath('datos.turno', 'Almuerzo');
    }

    public function test_una_mesa_no_se_ocupa_dos_veces_en_el_turno(): void
    {
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())->assertCreated();
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['hora' => '14:00']))
            ->assertCreated()
            ->assertJsonPath('datos.mesas', ['M1', 'M2', 'M3']);
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())
            ->assertConflict()
            ->assertJsonPath('codigo', 'SIN_DISPONIBILIDAD');
    }

    public function test_en_el_siguiente_turno_la_mesa_vuelve_a_estar_libre(): void
    {
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())->assertCreated();
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['hora' => '19:00']))
            ->assertCreated()
            ->assertJsonPath('datos.mesas', ['M7', 'M8']);
    }

    public function test_una_sola_reserva_activa_por_turno_y_cancelar_la_libera(): void
    {
        $cliente = $this->cliente();
        $uuid = $this->actingAs($cliente)->postJson('/v1/reservas', $this->pedido())->json('datos.uuid');

        $this->postJson('/v1/reservas', $this->pedido(['adultos' => 2]))
            ->assertJsonPath('codigo', 'RESERVA_DUPLICADA_EN_TURNO');
        $this->postJson("/v1/reservas/{$uuid}/cancelacion")->assertOk()->assertJsonPath('datos.estado', 'cancelada');
        $this->postJson('/v1/reservas', $this->pedido())
            ->assertCreated()
            ->assertJsonPath('datos.mesas', ['M7', 'M8']);
    }

    public function test_un_cliente_no_ve_reservas_ajenas(): void
    {
        $uuid = $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())->json('datos.uuid');

        $this->actingAs($this->cliente())->getJson("/v1/reservas/{$uuid}")->assertNotFound();
        $this->postJson("/v1/reservas/{$uuid}/cancelacion")->assertNotFound();
    }

    public function test_rechaza_fechas_fuera_de_plazo_y_grupos_grandes(): void
    {
        $this->actingAs($this->cliente());

        $this->postJson('/v1/reservas', $this->pedido(['fecha' => '2026-12-01', 'hora' => '12:00', 'adultos' => 2]))
            ->assertCreated();
        $this->postJson('/v1/reservas', $this->pedido(['fecha' => '2027-02-01']))
            ->assertJsonPath('codigo', 'FUERA_DE_PLAZO');
        $this->postJson('/v1/reservas', $this->pedido(['adultos' => 11]))
            ->assertJsonPath('codigo', 'GRUPO_EXCEDE_CAPACIDAD');
    }

    public function test_la_disponibilidad_lista_horas_por_turno(): void
    {
        $this->getJson('/v1/disponibilidad?fecha=2026-12-05&personas=4')
            ->assertOk()
            ->assertJsonPath('datos.0.horas.0', '12:00')
            ->assertJsonCount(10, 'datos.0.horas')
            ->assertJsonCount(9, 'datos.1.horas');
    }

    public function test_recepcion_atiende_sin_reserva_y_ve_el_plano(): void
    {
        $this->travelTo('2026-12-01 13:00:00');
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Recepcion]));

        $uuid = $this->postJson('/v1/recepcion/reservas', ['nombre_contacto' => 'Cliente', 'adultos' => 2])
            ->assertCreated()->assertJsonPath('datos.estado', 'llego')->json('datos.uuid');
        $turno = $this->getJson('/v1/recepcion/turnos')->json('datos.0.uuid');

        $this->getJson("/v1/recepcion/plano?fecha=2026-12-01&turno={$turno}")
            ->assertOk()->assertJsonPath('datos.4.estado', 'llego');
        $this->patchJson("/v1/recepcion/reservas/{$uuid}/estado", ['estado' => 'cancelada'])
            ->assertJsonPath('codigo', 'ESTADO_NO_PERMITIDO');
        $this->patchJson("/v1/recepcion/reservas/{$uuid}/estado", ['estado' => 'completada'])->assertOk();
    }

    public function test_los_permisos_dependen_del_rol(): void
    {
        $this->actingAs($this->cliente())->getJson('/v1/admin/mesas')->assertForbidden();
        $this->getJson('/v1/recepcion/turnos')->assertForbidden();
    }

    public function test_no_se_desactiva_una_mesa_con_reservas(): void
    {
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())->assertCreated();
        $mesa = Mesa::query()->where('numero', 'M7')->firstOrFail();

        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Administrador]))
            ->deleteJson("/v1/admin/mesas/{$mesa->uuid}")
            ->assertConflict()
            ->assertJsonPath('codigo', 'RECURSO_EN_USO');
    }
}
