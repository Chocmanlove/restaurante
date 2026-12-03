# Modelo de datos — Rincón Criollo

**Estado:** aprobado · **Fecha:** 2026-11-30

Las llaves foráneas apuntan a `id`. La API expone solo `uuid`.
Salvo las tablas intermedias, todas llevan `id`, `uuid`, `creado_en` y `actualizado_en`.

## Relaciones

```
usuarios ──< reservas >── turnos
                │
                └──< reserva_mesa >── mesas >── zonas
                                        │
combinaciones ──< combinacion_mesa >────┘

categorias_platos ──< platos
```

## Tablas

### usuarios · modelo `Usuario`
| Columna | Tipo | Nota |
|---|---|---|
| nombre | string | |
| correo | string, único | Para iniciar sesión |
| celular | string | |
| contrasena | string | Cifrada |
| rol | string | `cliente`, `mesero`, `cocinero`, `administrador` |
| correo_verificado_en | datetime, nulo | |
| token_recuerdo | string, nulo | |
| eliminado_en | datetime, nulo | |

### zonas · `Zona`
`nombre` (único), `activa`.

### mesas · `Mesa`
`zona_id`, `numero` (único), `sillas`, `posicion_x`, `posicion_y`, `activa`, `motivo_averia` (nulo).

### combinaciones · `Combinacion`
`nombre`, `capacidad`, `activa`.

### combinacion_mesa · tabla intermedia
`combinacion_id`, `mesa_id` (par único).

### turnos · `Turno`
`nombre` (único), `hora_inicio`, `hora_ultima_reserva`, `activo`.

| Turno | Primera hora | Última hora |
|---|---|---|
| Almuerzo | 12:00 | 16:30 |
| Cena | 17:00 | 21:00 |

### reservas · `Reserva`
| Columna | Tipo | Nota |
|---|---|---|
| codigo | string, único | Lo ve el cliente |
| usuario_id | FK, nulo | Nulo solo si recepción atiende a un cliente sin reserva |
| nombre_contacto | string | |
| celular_contacto | string, nulo | |
| fecha | date | |
| hora | time | Hora de llegada |
| turno_id | FK | |
| combinacion_id | FK, nulo | Solo si se unieron mesas |
| zona_preferida_id | FK, nulo | |
| adultos | entero | Mínimo 1 |
| ninos | entero | |
| bebes | entero | No ocupan silla; piden silla de bebé |
| ocasion | string, nulo | |
| movilidad_reducida | booleano | |
| alergias | string, nulo | |
| comentarios | text, nulo | |
| estado | string | `confirmada`, `llego`, `completada`, `cancelada`, `no_llego` |
| activa | 1 o nulo | Con índice único `usuario_id` + `fecha` + `turno_id` + `activa` |
| cancelada_en | datetime, nulo | |

### reserva_mesa · tabla intermedia
`reserva_id`, `mesa_id`, `fecha`, `turno_id`, `activa` (1 o nulo).

**Índice único:** `mesa_id` + `fecha` + `turno_id` + `activa`.

### categorias_platos · `CategoriaPlato`
`nombre` (único), `orden`, `activa`.

### platos · `Plato`
`categoria_plato_id`, `nombre`, `descripcion`, `precio` (decimal 8,2, nulo si aún no se define), `imagen` (nulo), `imagen_credito` (nulo), `disponible`. `nombre` es único y `precio` obligatorio al guardar.

### reserva_plato
`reserva_id`, `plato_id`, `nombre`, `cantidad`, `precio_unitario` (copia al momento de reservar).

La tabla `reservas` suma `total`, `adelanto`, `metodo_pago`, `estado_pago` (`pagado`, `devuelto`, `retenido`) y `pagado_en`.

### imagenes_sitio · `ImagenSitio`
`clave` (único), `nombre`, `imagen`, `imagen_credito`.

### postulaciones · `Postulacion`
`nombre`, `apellido`, `telefono`, `mensaje`, `cv_ruta` (disco privado), `cv_extension`.

## Reglas de reserva

1. Personas que ocupan silla = `adultos` + `ninos`, entre 1 y 10.
2. Cada mesa se reserva una vez por fecha y turno.
3. El cliente o el mesero pueden elegir mesa en el plano; si no, se asigna la mesa libre más pequeña donde entre el grupo.
4. Si no hay, la unión libre con menos mesas y menos sillas sobrantes.
5. La zona preferida se respeta si hay espacio; si no, se avisa al cliente.
6. Al cancelar o no llegar, `activa` pasa a nulo: la mesa se libera y queda el historial.
7. El cliente puede cancelar hasta la hora de su reserva.
8. Cada cliente tiene como máximo una reserva activa por fecha y turno.
9. Se reserva con un mínimo de 2 horas y un máximo de 30 días de anticipación.

El índice único impide que dos clientes tomen la misma mesa a la vez, tanto en SQLite como en
MySQL: los valores nulos no chocan entre sí. Si la inserción falla, se busca otra mesa.

### datos_local · `DatosLocal`
Una sola fila: `direccion`, `telefono`, `ubicacion_mapa`.

### ajustes_reserva · `AjusteReserva`
Una sola fila: `adelanto_por_persona`. Sin platos, `reservas.total` queda nulo.

### auditorias · `Core/Logging/Auditoria`
Copia del usuario (id, nombre, correo, rol), `accion`, `referencia`, `exitosa`, `codigo_http`, `detalle` (sin claves ni pagos), `ip`, `creado_en`.

## Fuera de este modelo
- **Pagos reales:** el adelanto es simulado; no hay pasarela.
- **Tablas internas de Laravel:** se mantienen en inglés.
