<?php

declare(strict_types=1);

namespace App\Modules\Carta\Services;

use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Carta\Mappers\CartaMapper;
use App\Modules\Carta\Repositories\CartaRepository;
use Illuminate\Contracts\Filesystem\Factory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

final class ImagenService
{
    public const CARPETA = 'imagenes';

    public function __construct(
        private readonly CartaRepository $carta,
        private readonly Factory $archivos,
    ) {}

    /** @return list<array<string, mixed>> */
    public function delSitio(): array
    {
        return $this->carta->imagenesSitio()->map(CartaMapper::imagenSitio(...))->values()->all();
    }

    /** @return array<string, mixed> */
    public function cambiarDePlato(string $uuid, UploadedFile $archivo): array
    {
        $plato = $this->carta->plato($uuid) ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
        $this->reemplazar($plato, $archivo);

        return CartaMapper::plato($plato);
    }

    /** @return array<string, mixed> */
    public function cambiarDelSitio(string $clave, UploadedFile $archivo): array
    {
        $imagen = $this->carta->imagenSitio($clave) ?? throw new ErrorDominio(ErrorGeneral::NoEncontrado);
        $this->reemplazar($imagen, $archivo);

        return CartaMapper::imagenSitio($imagen);
    }

    public function ruta(string $nombre): string
    {
        $ruta = self::CARPETA.'/'.$nombre;

        if (! $this->disco()->exists($ruta)) {
            throw new ErrorDominio(ErrorGeneral::NoEncontrado);
        }

        return $this->disco()->path($ruta);
    }

    private function reemplazar(Model $modelo, UploadedFile $archivo): void
    {
        $anterior = $modelo->imagen;
        $nombre = basename((string) $this->disco()->putFile(self::CARPETA, $archivo));
        $modelo->forceFill(['imagen' => $nombre, 'imagen_credito' => null])->save();

        if ($anterior !== null) {
            $this->disco()->delete(self::CARPETA.'/'.$anterior);
        }
    }

    private function disco(): Filesystem
    {
        return $this->archivos->disk('public');
    }
}
