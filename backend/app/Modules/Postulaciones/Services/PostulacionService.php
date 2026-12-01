<?php

declare(strict_types=1);

namespace App\Modules\Postulaciones\Services;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Postulaciones\Models\Postulacion;
use App\Modules\Postulaciones\Repositories\PostulacionRepository;
use Illuminate\Contracts\Filesystem\Factory as Archivos;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Throwable;

final class PostulacionService
{
    public function __construct(
        private readonly PostulacionRepository $postulaciones,
        private readonly Archivos $archivos,
    ) {}

    /** @param array{nombre: string, apellido: string, telefono: string, mensaje: string} $datos */
    public function registrar(array $datos, UploadedFile $cv): void
    {
        // Disco privado: el CV nunca queda accesible desde la web.
        $ruta = $this->disco()->putFile('cv', $cv);

        try {
            $this->postulaciones->crear([...$datos, 'cv_ruta' => $ruta, 'cv_extension' => $cv->extension()]);
        } catch (Throwable $e) {
            $this->disco()->delete($ruta);

            throw $e;
        }
    }

    /** @return Collection<int, Postulacion> */
    public function recientes(): Collection
    {
        return $this->postulaciones->recientes();
    }

    /** @return array{contenido: string, nombre: string} */
    public function cv(string $uuid): array
    {
        $postulacion = $this->buscar($uuid);
        $contenido = $this->disco()->get($postulacion->cv_ruta)
            ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
        $nombre = str("cv {$postulacion->nombre} {$postulacion->apellido}")->slug();

        return ['contenido' => $contenido, 'nombre' => "{$nombre}.{$postulacion->cv_extension}"];
    }

    public function eliminar(string $uuid): void
    {
        $postulacion = $this->buscar($uuid);
        $this->postulaciones->eliminar($postulacion);
        $this->disco()->delete($postulacion->cv_ruta);
    }

    private function buscar(string $uuid): Postulacion
    {
        return $this->postulaciones->buscar($uuid)
            ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
    }

    private function disco(): Filesystem
    {
        return $this->archivos->disk('local');
    }
}
