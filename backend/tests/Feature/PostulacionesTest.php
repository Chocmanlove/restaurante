<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use App\Modules\Postulaciones\Models\Postulacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class PostulacionesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    /** @return array<string, mixed> */
    private function pedido(?UploadedFile $cv = null): array
    {
        return [
            'nombre' => 'Persona', 'apellido' => 'De Prueba', 'telefono' => '900000000',
            'mensaje' => 'Quiero ser parte del equipo.',
            'cv' => $cv ?? UploadedFile::fake()->create('mi cv.pdf', 100, 'application/pdf'),
        ];
    }

    public function test_cualquiera_puede_postular_y_el_cv_queda_privado(): void
    {
        $this->post('/v1/postulaciones', $this->pedido(), ['Accept' => 'application/json'])->assertCreated();

        Storage::disk('local')->assertExists(Postulacion::query()->sole()->cv_ruta);
    }

    public function test_rechaza_archivos_no_permitidos_o_muy_pesados(): void
    {
        foreach ([
            UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
            UploadedFile::fake()->create('enorme.pdf', 6000, 'application/pdf'),
        ] as $archivo) {
            $this->post('/v1/postulaciones', $this->pedido($archivo), ['Accept' => 'application/json'])
                ->assertUnprocessable()
                ->assertJsonStructure(['errores' => ['cv']]);
        }
    }

    public function test_solo_el_administrador_ve_descarga_y_elimina(): void
    {
        $this->post('/v1/postulaciones', $this->pedido(), ['Accept' => 'application/json']);
        $postulacion = Postulacion::query()->sole();
        $ruta = "/v1/admin/postulaciones/{$postulacion->uuid}";

        $this->getJson("{$ruta}/cv")->assertUnauthorized();
        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Recepcion]))
            ->getJson("{$ruta}/cv")->assertForbidden();

        $this->actingAs(Usuario::factory()->create(['rol' => Rol::Administrador]));
        $this->getJson('/v1/admin/postulaciones')->assertOk()->assertJsonMissingPath('datos.0.cv_ruta');
        $this->get("{$ruta}/cv")->assertOk()->assertDownload('cv-persona-de-prueba.pdf');
        $this->deleteJson($ruta)->assertOk();

        Storage::disk('local')->assertMissing($postulacion->cv_ruta);
        $this->assertDatabaseCount('postulaciones', 0);
    }
}
