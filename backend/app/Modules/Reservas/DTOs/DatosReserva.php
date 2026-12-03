<?php

declare(strict_types=1);

namespace App\Modules\Reservas\DTOs;

final readonly class DatosReserva
{
    public function __construct(
        public int $adultos,
        public int $ninos = 0,
        public int $bebes = 0,
        public ?string $zonaPreferida = null,
        public ?string $ocasion = null,
        public bool $movilidadReducida = false,
        public ?string $alergias = null,
        public ?string $comentarios = null,
        public ?string $mesa = null,
    ) {}

    /** @param array<string, mixed> $datos */
    public static function desde(array $datos): self
    {
        return new self(
            adultos: (int) $datos['adultos'],
            ninos: (int) ($datos['ninos'] ?? 0),
            bebes: (int) ($datos['bebes'] ?? 0),
            zonaPreferida: $datos['zona_preferida'] ?? null,
            ocasion: $datos['ocasion'] ?? null,
            movilidadReducida: (bool) ($datos['movilidad_reducida'] ?? false),
            alergias: $datos['alergias'] ?? null,
            comentarios: $datos['comentarios'] ?? null,
            mesa: $datos['mesa'] ?? null,
        );
    }

    /** Los bebés no ocupan silla. */
    public function personas(): int
    {
        return $this->adultos + $this->ninos;
    }
}
