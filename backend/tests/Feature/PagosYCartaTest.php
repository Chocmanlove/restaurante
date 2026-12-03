<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Carta\Models\CategoriaPlato;
use App\Modules\Carta\Models\Plato;
use Database\Seeders\CartaSeeder;
use Database\Seeders\SalonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class PagosYCartaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-01 09:00:00');
        $this->seed([SalonSeeder::class, CartaSeeder::class]);
    }

    /** @return array<string, mixed> */
    private function pedido(string $fecha = '2026-12-05', string $digitos = '4242'): array
    {
        return [
            'fecha' => $fecha, 'hora' => '13:00', 'adultos' => 2,
            'platos' => [['uuid' => Plato::query()->where('nombre', 'Papa a la huancaína')->value('uuid'), 'cantidad' => 3]],
            'pago' => ['metodo' => 'yape', 'digitos' => $digitos],
            'acepta_politicas' => true,
        ];
    }

    private function como(Rol $rol): Usuario
    {
        $usuario = Usuario::factory()->create(['rol' => $rol]);
        $this->actingAs($usuario);

        return $usuario;
    }

    public function test_se_cobra_la_mitad_de_los_platos(): void
    {
        $this->como(Rol::Cliente);

        $this->postJson('/v1/reservas', $this->pedido())
            ->assertCreated()
            ->assertJsonPath('datos.total', 45)
            ->assertJsonPath('datos.adelanto', 22.5)
            ->assertJsonPath('datos.estado_pago', 'pagado');
    }

    public function test_con_pago_rechazado_no_se_reserva(): void
    {
        $this->como(Rol::Cliente);

        $this->postJson('/v1/reservas', $this->pedido(digitos: '0000'))->assertJsonPath('codigo', 'PAGO_RECHAZADO');
        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_sin_platos_se_cobra_por_asiento_con_el_monto_vigente(): void
    {
        $this->como(Rol::Administrador);
        $this->putJson('/v1/admin/ajustes-reserva', ['adelanto_por_persona' => 0])->assertUnprocessable();
        $this->getJson('/v1/ajustes-reserva')->assertJsonPath('datos.adelanto_por_persona', 15);
        $this->putJson('/v1/admin/ajustes-reserva', ['adelanto_por_persona' => 20])->assertOk();
        $this->como(Rol::Cliente);
        $this->putJson('/v1/admin/ajustes-reserva', ['adelanto_por_persona' => 1])->assertForbidden();

        $this->postJson('/v1/reservas', [...$this->pedido(), 'adultos' => 2, 'ninos' => 1, 'bebes' => 1, 'platos' => []])
            ->assertCreated()
            ->assertJsonPath('datos.total', null)
            ->assertJsonPath('datos.adelanto', 60);
    }

    public function test_la_devolucion_depende_de_la_anticipacion(): void
    {
        $this->como(Rol::Cliente);
        $lejana = $this->postJson('/v1/reservas', $this->pedido())->json('datos.uuid');
        $cercana = $this->postJson('/v1/reservas', $this->pedido('2026-12-01'))->json('datos.uuid');

        $this->postJson("/v1/reservas/{$lejana}/cancelacion")->assertJsonPath('datos.estado_pago', 'devuelto');
        $this->postJson("/v1/reservas/{$cercana}/cancelacion")->assertJsonPath('datos.estado_pago', 'retenido');
    }

    public function test_el_panel_resume_el_periodo_solo_para_el_administrador(): void
    {
        $this->como(Rol::Cliente);
        $this->postJson('/v1/reservas', $this->pedido())->assertCreated();
        $url = '/v1/admin/reportes/panel?desde=2026-12-01&hasta=2026-12-07';
        $this->getJson($url)->assertForbidden();
        $this->como(Rol::Administrador);

        $this->getJson($url)->assertOk()
            ->assertJsonPath('datos.totales.reservas', 1)
            ->assertJsonPath('datos.totales.adelantos_cobrados', 22.5)
            ->assertJsonPath('datos.platos.0.cantidad', 3)
            ->assertJsonCount(7, 'datos.por_dia');
    }

    public function test_la_cocina_ve_los_pedidos_y_nada_mas(): void
    {
        $this->como(Rol::Cliente);
        $this->postJson('/v1/reservas', $this->pedido())->assertCreated();
        $this->como(Rol::Cocinero);

        $this->getJson('/v1/cocina/pedidos?fecha=2026-12-05')
            ->assertOk()
            ->assertJsonPath('datos.0.platos.0.cantidad', 3)
            ->assertJsonMissingPath('datos.0.celular_contacto');
        $this->getJson('/v1/recepcion/turnos')->assertForbidden();
        $this->getJson('/v1/admin/usuarios')->assertForbidden();
    }

    public function test_no_se_repite_el_nombre_de_un_plato(): void
    {
        $this->como(Rol::Administrador);
        $datos = [
            'categoria_uuid' => CategoriaPlato::query()->value('uuid'),
            'nombre' => '  AJÍ  de gallina ', 'descripcion' => 'Otro', 'precio' => 20,
        ];

        $this->postJson('/v1/admin/platos', $datos)->assertUnprocessable()->assertJsonPath('errores.nombre.0', 'Ya existe un plato con ese nombre.');
        $this->postJson('/v1/admin/platos', [...$datos, 'nombre' => 'Tacu tacu'])->assertCreated();
        $this->postJson('/v1/admin/platos', [...$datos, 'nombre' => 'Anticucho', 'precio' => null])->assertUnprocessable();
    }

    public function test_el_administrador_sube_la_foto_de_un_plato(): void
    {
        Storage::fake('public');
        $this->como(Rol::Administrador);
        $uuid = Plato::query()->value('uuid');

        $url = $this->post("/v1/admin/platos/{$uuid}/imagen", ['imagen' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg')], ['Accept' => 'application/json'])
            ->assertOk()->json('datos.imagen');
        $this->get($url)->assertOk();
        $this->post("/v1/admin/platos/{$uuid}/imagen", ['imagen' => UploadedFile::fake()->create('virus.exe', 10)], ['Accept' => 'application/json'])
            ->assertUnprocessable();
    }

    public function test_solo_el_administrador_cambia_los_datos_del_local(): void
    {
        $datos = ['direccion' => 'Av. Prueba 123', 'telefono' => '999 888 777', 'ubicacion_mapa' => '-12.0464,-77.0428'];

        $this->getJson('/v1/datos-local')->assertOk()->assertJsonPath('datos.direccion', null);
        $this->como(Rol::Mesero);
        $this->putJson('/v1/admin/datos-local', $datos)->assertForbidden();
        $this->como(Rol::Administrador);
        $this->putJson('/v1/admin/datos-local', [...$datos, 'ubicacion_mapa' => 'https://otro.sitio'])->assertUnprocessable();
        $this->putJson('/v1/admin/datos-local', $datos)->assertOk();
        $this->getJson('/v1/datos-local')->assertJsonPath('datos.telefono', '999 888 777');
        $this->assertDatabaseCount('datos_local', 1);
    }
}
