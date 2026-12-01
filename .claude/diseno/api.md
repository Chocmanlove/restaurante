# Contrato de la API — Rincón Criollo

**Estado:** aprobado · **Base:** `/v1` · **Datos:** [modelo-datos.md](modelo-datos.md)

## Convenciones
- JSON, con campos en español y `snake_case`. Los recursos se identifican por `uuid`.
- Fechas `AAAA-MM-DD`, horas `HH:mm`, zona horaria `America/Lima`.
- Sesión con Sanctum por cookie: antes de enviar datos se pide `GET /sanctum/csrf-cookie`.
  Frontend y API deben compartir el dominio principal.

### Respuesta correcta
```json
{ "estado": "exito", "datos": {}, "mensaje": null }
```

### Respuesta con error
```json
{
  "estado": "error",
  "codigo": "SIN_DISPONIBILIDAD",
  "mensaje": "No hay mesas libres en ese turno.",
  "errores": {}
}
```

## Endpoints
Acceso: **P** público · **C** cliente · **R** recepción · **A** administrador (A incluye lo de R).

### Autenticación
| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| POST | `/registro` | P | `nombre`, `correo`, `celular`, `contrasena`, `contrasena_confirmation` |
| POST | `/sesion` | P | Inicia sesión: `correo`, `contrasena` |
| DELETE | `/sesion` | C R A | Cierra sesión |
| GET | `/perfil` | C R A | Datos y rol del usuario |
| PUT | `/perfil` | C R A | Actualiza `nombre` y `celular` |
| POST | `/contrasena/recuperar` | P | Envía el enlace al correo |
| POST | `/contrasena/restablecer` | P | Cambia la contraseña |

`contrasena_confirmation` mantiene el sufijo que exige la regla `confirmed` de Laravel.

### Carta y disponibilidad
| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| GET | `/carta` | P | Categorías activas con sus platos |
| GET | `/zonas` | P | Zonas activas |
| GET | `/disponibilidad?fecha=&personas=&zona=` | P | Turnos y horas disponibles |

### Reservas del cliente
| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| GET | `/reservas` | C | Mis reservas |
| POST | `/reservas` | C | Crea una reserva |
| GET | `/reservas/{uuid}` | C | Detalle |
| POST | `/reservas/{uuid}/cancelacion` | C | Cancela |

```json
{
  "fecha": "2026-12-05",
  "hora": "13:00",
  "adultos": 6,
  "ninos": 2,
  "bebes": 0,
  "zona_preferida": null,
  "ocasion": "cumpleanos",
  "movilidad_reducida": false,
  "alergias": null,
  "comentarios": null
}
```

La respuesta (201) incluye `codigo`, `estado`, `turno`, `mesas` y `zona_respetada`.

### Recepción
| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| GET | `/recepcion/turnos` | R A | Turnos activos |
| GET | `/recepcion/reservas?fecha=&turno=` | R A | Reservas del día |
| GET | `/recepcion/plano?fecha=&turno=` | R A | Mesas libres y ocupadas |
| POST | `/recepcion/reservas` | R A | Cliente sin reserva (`nombre_contacto`) |
| PATCH | `/recepcion/reservas/{uuid}/estado` | R A | `llego`, `completada`, `no_llego`, `cancelada` |

### Administración
Listar, ver, crear, editar y desactivar (`GET`, `GET /{uuid}`, `POST`, `PUT`, `DELETE`) en:
`/admin/zonas`, `/admin/mesas`, `/admin/combinaciones`, `/admin/turnos`,
`/admin/categorias-platos`, `/admin/platos` y `/admin/usuarios`.

| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| GET | `/admin/reportes/reservas?desde=&hasta=` | A | Totales por estado y turno |

### Postulaciones
| Método | Ruta | Acceso | Hace |
|---|---|---|---|
| POST | `/postulaciones` | P | `multipart/form-data`: `nombre`, `apellido`, `telefono`, `mensaje`, `cv` (PDF o Word, 5 MB). 5 por minuto |
| GET | `/admin/postulaciones` | A | Las 200 más recientes |
| GET | `/admin/postulaciones/{uuid}/cv` | A | Descarga el CV |
| DELETE | `/admin/postulaciones/{uuid}` | A | Elimina la postulación y su archivo |

## Códigos de error
| Código | HTTP |
|---|---|
| `DATOS_INVALIDOS` | 422 |
| `CREDENCIALES_INVALIDAS` | 401 |
| `NO_AUTENTICADO` | 401 |
| `SIN_PERMISO` | 403 |
| `NO_ENCONTRADO` | 404 |
| `SIN_DISPONIBILIDAD` | 409 |
| `RESERVA_DUPLICADA_EN_TURNO` | 409 |
| `RESERVA_NO_CANCELABLE` | 409 |
| `FUERA_DE_PLAZO` | 422 |
| `GRUPO_EXCEDE_CAPACIDAD` | 422 |
| `RECURSO_EN_USO` | 409 |
| `ESTADO_NO_PERMITIDO` | 409 |
| `ENLACE_INVALIDO` | 422 |
| `SESION_EXPIRADA` | 419 |
| `METODO_NO_PERMITIDO` | 405 |
| `DEMASIADAS_SOLICITUDES` | 429 |
| `ERROR_SERVIDOR` | 500 |
