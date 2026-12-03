<?php

declare(strict_types=1);

namespace App\Core\Logging;

/** Traduce cada ruta que se audita a una frase para el panel. */
final class CatalogoAcciones
{
    private const ACCIONES = [
        'POST v1/sesion' => 'Inicio de sesión',
        'DELETE v1/sesion' => 'Cierre de sesión',
        'POST v1/registro' => 'Registro de cuenta',
        'PUT v1/perfil' => 'Actualización de perfil',
        'POST v1/contrasena/recuperar' => 'Solicitud de recuperación de contraseña',
        'POST v1/contrasena/restablecer' => 'Cambio de contraseña',
        'POST v1/reservas' => 'Reserva creada',
        'POST v1/reservas/{uuid}/cancelacion' => 'Reserva cancelada por el cliente',
        'POST v1/recepcion/reservas' => 'Atención sin reserva',
        'PATCH v1/recepcion/reservas/{uuid}/estado' => 'Cambio de estado de reserva',
        'POST v1/recepcion/reservas/{uuid}/mesa' => 'Cambio de mesa',
        'PATCH v1/operacion/mesas/{uuid}/averia' => 'Estado de mesa (avería o reparación)',
        'POST v1/postulaciones' => 'Postulación recibida',
        'GET v1/admin/postulaciones/{uuid}/cv' => 'Descarga de CV',
        'DELETE v1/admin/postulaciones/{uuid}' => 'Postulación eliminada',
        'PUT v1/admin/ajustes-reserva' => 'Cambio del adelanto por asiento',
        'PUT v1/admin/datos-local' => 'Cambio de datos del local',
        'POST v1/admin/platos/{uuid}/imagen' => 'Cambio de foto de plato',
        'POST v1/admin/imagenes-sitio/{clave}' => 'Cambio de foto del sitio',
    ];

    private const RECURSOS = [
        'usuarios' => 'usuario', 'platos' => 'plato', 'categorias-platos' => 'categoría', 'mesas' => 'mesa',
        'combinaciones' => 'unión de mesas', 'zonas' => 'zona', 'turnos' => 'turno',
    ];

    private const VERBOS = ['POST' => 'Creación', 'PUT' => 'Edición', 'DELETE' => 'Desactivación'];

    /** Nulo si la ruta no se audita: las consultas comunes no se registran. */
    public static function describir(string $metodo, string $ruta): ?string
    {
        if (isset(self::ACCIONES["{$metodo} {$ruta}"])) {
            return self::ACCIONES["{$metodo} {$ruta}"];
        }

        if ($metodo === 'GET') {
            return null;
        }

        if (preg_match('#^v1/admin/([a-z-]+)(/\{uuid\})?$#', $ruta, $partes) && isset(self::RECURSOS[$partes[1]])) {
            return self::VERBOS[$metodo].' de '.self::RECURSOS[$partes[1]];
        }

        // Una ruta nueva sin nombre igual queda registrada.
        return "{$metodo} {$ruta}";
    }
}
