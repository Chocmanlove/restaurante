<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Carta\Models\ImagenSitio;
use App\Modules\Carta\Models\Plato;
use App\Modules\Carta\Services\ImagenService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Fotos con licencia libre guardadas en `database/seeders/imagenes`; ver `creditos.json`. */
class ImagenSeeder extends Seeder
{
    private const SECCIONES = ['portada' => 'Portada del inicio', 'historia' => 'Nuestra historia', 'equipo' => 'Únete al equipo'];

    public function run(): void
    {
        $creditos = json_decode((string) file_get_contents(__DIR__.'/imagenes/creditos.json'), true);

        foreach (self::SECCIONES as $clave => $nombre) {
            $imagen = ImagenSitio::query()->firstOrCreate(['clave' => $clave], ['nombre' => $nombre]);
            $this->asignar($imagen, $creditos[$clave] ?? null);
        }

        foreach (Plato::query()->get() as $plato) {
            $this->asignar($plato, $creditos[$plato->nombre] ?? null);
        }
    }

    /**
     * No reemplaza las fotos que el administrador ya haya subido.
     *
     * @param  array{archivo: string, credito: string|null}|null  $foto
     */
    private function asignar(Model $modelo, ?array $foto): void
    {
        if ($foto === null || $modelo->imagen !== null) {
            return;
        }

        Storage::disk('public')->put(
            ImagenService::CARPETA.'/'.$foto['archivo'],
            (string) file_get_contents(__DIR__.'/imagenes/'.$foto['archivo']),
        );
        $modelo->forceFill(['imagen' => $foto['archivo'], 'imagen_credito' => $foto['credito']])->save();
    }
}
