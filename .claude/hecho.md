# Hecho

Lo terminado, con lo más reciente arriba. Lo pendiente está en [plan.md](plan.md).

## 2026-11-30
- Diseño moderno: encabezado flotante con menú para celular, formas curvas, tarjetas y botones
  redondeados.
- Página **Nuestra historia** (`/nosotros`): reseña, misión, visión y valores.
- Página **Únete al equipo** (`/equipo`): formulario con CV; el administrador ve, descarga y elimina
  las postulaciones. 25 pruebas del backend (en SQLite).
- 5.1 22 pruebas del backend en SQLite y MySQL 8. Con 14 reservas simultáneas en MySQL se ocupan
  las 8 mesas sin repetir ninguna (se corrigieron los reintentos, que eran insuficientes).
- 5.2 (parte) Lighthouse local: inicio 99, carta 93, ingreso 96 en Performance móvil; 100 en
  Accessibility y Best Practices; SEO 100 en las páginas indexables.
- 4.1 y 4.2 Paneles de recepción y administración, con reporte de reservas (1.6: el panel de
  administración se construyó sin maqueta previa).
- 3.1 a 3.6 shadcn/ui, carta, ingreso, registro, recuperación de contraseña, reserva,
  "Mis reservas" y botón "Pagar" sin cobro.
- 2.1 a 2.7 Backend en Laravel 13: migraciones, Sanctum, roles, mesas, disponibilidad,
  asignación y reservas.
- Recorrido completo en navegador (cliente, recepción y administrador).
- 3.3 (parte) Página de inicio en `frontend/`. Lighthouse local en producción: 100 en
  Performance, Accessibility, Best Practices y SEO, en móvil y escritorio, aún sin fotos ni mapa.
- 3.2 (parte) Tema de colores y layout principal.
- 3.1 (parte) Proyecto `frontend/` creado con Next.js 16.4.6, React 19 y Tailwind 4.
- 1.5 [Maquetas](https://claude.ai/artifact/TxcTQy8vARLq5gzwUZwn2x) aprobadas.
- 1.4 [Contrato de la API](diseno/api.md) aprobado.
- Análisis inicial: alcance, datos de reserva, lógica de mesas, Lighthouse, pagos y colores.
- Documentación del proyecto en `.claude/`.
- 1.1 Reglas de reservas: turnos, cancelación y límites.
- 1.2 Reglas de unión de mesas: combinaciones definidas por el administrador.
- 1.3 [Modelo de datos](diseno/modelo-datos.md) en español, aprobado.

## Decisiones
| Fecha | Decisión |
|---|---|
| 2026-11-30 | Es una aplicación web |
| 2026-11-30 | Frontend en React (con Next.js) |
| 2026-11-30 | Backend como API en Laravel |
| 2026-11-30 | SQLite en desarrollo y MySQL después; esquema con migraciones de Laravel |
| 2026-11-30 | Tablas, modelos y dominio en español |
| 2026-11-30 | Usar las arquitecturas predefinidas |
| 2026-11-30 | Sin adelanto por reserva |
| 2026-11-30 | Para reservar es obligatorio tener cuenta e iniciar sesión |
| 2026-11-30 | Salón: M1–M4 (4 sillas, salón principal), M5–M6 (2, terraza), M7–M8 (6, privado) |
| 2026-11-30 | Uniones: M1+M2 = 6, M3+M4 = 6, M1+M2+M3 = 8, M5+M6 = 4, M7+M8 = 10 |
| 2026-11-30 | Horario: todos los días de 12:00 a 23:00, turnos cada 30 min, última reserva 21:00 |
| 2026-11-30 | Sin duración por tamaño de grupo |
| 2026-11-30 | Sin aprobación del administrador para grupos grandes |
| 2026-11-30 | Pagos: por ahora solo un botón "Pagar"; el cobro real queda para una etapa posterior |
| 2026-11-30 | Dos turnos (almuerzo y cena): cada mesa se reserva una vez por turno |
| 2026-11-30 | Colores: paleta A, "Ají y huacatay" |
| 2026-11-30 | Autenticación con Laravel Sanctum |
| 2026-11-30 | Tablas internas de Laravel en inglés |
| 2026-11-30 | Arquitectura React Feature-based aprobada |
| 2026-11-30 | El cliente cancela hasta la hora de su reserva |
| 2026-11-30 | Una reserva activa por cliente en cada fecha y turno |
| 2026-11-30 | Los bebés no ocupan silla; recepción registra clientes sin reserva ni cuenta |
| 2026-11-30 | Anticipación de la reserva: de 2 horas a 30 días |
| 2026-11-30 | La web reenvía `/v1` y `/sanctum` a Laravel: mismo dominio, sin CORS |
| 2026-11-30 | No se instala Laravel Boost (dependencia no aprobada) |
| 2026-11-30 | Compatibilidad con PHP 8.3: `platform` en Composer y Symfony 7.4 (sin pruebas ejecutadas, a pedido del usuario) |
