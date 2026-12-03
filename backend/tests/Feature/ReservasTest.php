<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Carta\Models\Plato;
use App\Modules\Mesas\Models\Mesa;
use Database\Seeders\CartaSeeder;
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
        $this->seed([SalonSeeder::class, CartaSeeder::class]);
    }

    /** @return array<string, mixed> */
    private function pedido(array $cambios = []): array
    {
        return [
            'fecha' => '2026-12-05', 'hora' => '13:00', 'adultos' => 6, 'ninos' => 2,
            'platos' => [['uuid' => $this->plato('Lomo saltado')->uuid, 'cantidad' => 3]],
            'pago' => ['metodo' => 'tarjeta', 'digitos' => '4242'],
            'acepta_politicas' => true,
            ...$cambios,
        ];
    }

    private function plato(string $nombre): Plato
    {
        return Plato::query()->where('nombre', $nombre)->firstOrFail();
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
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Mesero]));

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

    public function test_una_mesa_averiada_no_se_asigna_y_reubica_las_reservas(): void
    {
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido())->assertJsonPath('datos.mesas', ['M7', 'M8']);
        $uuid = Mesa::query()->where('numero', 'M7')->value('uuid');
        $this->patchJson("/v1/operacion/mesas/{$uuid}/averia", ['motivo' => 'Pata rota'])->assertForbidden();

        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Cocinero]))
            ->patchJson("/v1/operacion/mesas/{$uuid}/averia", ['motivo' => 'Pata rota'])
            ->assertOk()
            ->assertJsonPath('datos.reubicadas.0.mesas', ['M1', 'M2', 'M3'])
            ->assertJsonCount(0, 'datos.reservas_afectadas');
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['fecha' => '2026-12-06']))
            ->assertCreated()
            ->assertJsonPath('datos.mesas', ['M1', 'M2', 'M3']);

        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Mesero]))
            ->patchJson("/v1/operacion/mesas/{$uuid}/averia", ['motivo' => null])->assertOk();
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['fecha' => '2026-12-07']))
            ->assertJsonPath('datos.mesas', ['M7', 'M8']);
    }

    public function test_el_mesero_traspasa_a_un_cliente_sentado_solo_a_una_mesa_libre(): void
    {
        $this->travelTo('2026-12-01 13:00:00');
        $mesero = Usuario::factory()->create(['rol' => Rol::Mesero]);
        $this->actingAs($mesero);
        $primera = $this->postJson('/v1/recepcion/reservas', ['nombre_contacto' => 'Uno', 'adultos' => 2])->json('datos');
        $segunda = $this->postJson('/v1/recepcion/reservas', ['nombre_contacto' => 'Dos', 'adultos' => 2])->json('datos');
        $averiada = Mesa::query()->where('numero', $primera['mesas'][0])->value('uuid');

        // Un cliente sentado no se mueve solo.
        $this->patchJson("/v1/operacion/mesas/{$averiada}/averia", ['motivo' => 'Pata rota'])
            ->assertJsonPath('datos.reubicadas', [])
            ->assertJsonPath('datos.reservas_afectadas.0.estado', 'llego');

        $destinos = collect($this->getJson("/v1/recepcion/reservas/{$primera['uuid']}/destinos")->assertOk()->json('datos'));
        $numeros = $destinos->pluck('mesas')->flatten();
        $this->assertNotContains($primera['mesas'][0], $numeros);
        $this->assertNotContains($segunda['mesas'][0], $numeros);

        $this->postJson("/v1/recepcion/reservas/{$primera['uuid']}/mesa", ['destino' => '999'])
            ->assertJsonPath('codigo', 'MESA_NO_DISPONIBLE');
        $this->postJson("/v1/recepcion/reservas/{$primera['uuid']}/mesa", ['destino' => $destinos[0]['clave']])
            ->assertOk()
            ->assertJsonPath('datos.mesas', $destinos[0]['mesas'])
            ->assertJsonPath('datos.codigo', $primera['codigo'])
            ->assertJsonPath('datos.estado', 'llego');

        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Cocinero]))
            ->getJson("/v1/recepcion/reservas/{$primera['uuid']}/destinos")->assertForbidden();
    }

    public function test_solo_marcando_la_opcion_se_atiende_fuera_de_horario(): void
    {
        $this->travelTo('2026-12-01 22:00:00');
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Mesero]));
        $cliente = ['nombre_contacto' => 'Tarde', 'adultos' => 2];

        $this->postJson('/v1/recepcion/reservas', $cliente)->assertJsonPath('codigo', 'FUERA_DE_PLAZO');
        $this->postJson('/v1/recepcion/reservas', [...$cliente, 'fuera_de_horario' => true])
            ->assertCreated()
            ->assertJsonPath('datos.turno', 'Cena')
            ->assertJsonPath('datos.fuera_de_horario', true);
    }

    public function test_el_cliente_elige_su_mesa_en_el_mapa(): void
    {
        $url = '/v1/disponibilidad/mapa?fecha=2026-12-05&hora=13:00&personas=2';
        $this->assertContains('M4', $this->getJson($url)->assertOk()->json('datos.opciones.*.clave'));
        $this->assertNotContains('M1+M2', $this->getJson($url)->json('datos.opciones.*.clave'));

        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['adultos' => 2, 'ninos' => 0, 'mesa' => 'M4']))
            ->assertCreated()->assertJsonPath('datos.mesas', ['M4']);
        $this->actingAs($this->cliente())->postJson('/v1/reservas', $this->pedido(['adultos' => 2, 'ninos' => 0, 'mesa' => 'M4']))
            ->assertJsonPath('codigo', 'MESA_NO_DISPONIBLE');
        $this->postJson('/v1/reservas', $this->pedido(['adultos' => 2, 'ninos' => 0, 'mesa' => 'M1+M2']))
            ->assertJsonPath('codigo', 'MESA_NO_DISPONIBLE');
        $this->assertSame('ocupada', collect($this->getJson($url)->json('datos.mesas'))->firstWhere('numero', 'M4')['estado']);
    }

    public function test_el_mesero_puede_unir_mesas_desde_el_mapa(): void
    {
        $this->travelTo('2026-12-01 13:00:00');
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Mesero]));

        $this->assertContains('M1+M2', $this->getJson('/v1/recepcion/mapa?personas=2')->json('datos.opciones.*.clave'));
        $this->postJson('/v1/recepcion/reservas', ['nombre_contacto' => 'Grupo', 'adultos' => 2, 'mesa' => 'M1+M2'])
            ->assertCreated()->assertJsonPath('datos.mesas', ['M1', 'M2']);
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
