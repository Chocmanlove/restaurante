# Hecho

Lo terminado, con lo más reciente arriba. Lo pendiente está en [plan.md](plan.md).

## 2026-12-05
- Panel: crear y editar registros se abre en una ventana emergente, no encima de la tabla.
- Foto en la tarjeta "Únete al equipo" del inicio (imagen del sitio `equipo`). Falta confirmar
  su licencia antes de publicar.
- `npm run dev` vuelve a reenviar `/v1` y `/sanctum` a Laravel; la exportación estática se aplica
  solo fuera de desarrollo.

## 2026-12-03
- `DB_HOST=localhost` sincronizado en la configuración de despliegue; comprobados `/v1/carta`,
  `/v1/datos-local` y `/v1/imagenes/portada.jpg` respondiendo correctamente en producción.
- El ZIP de Hostinger incluye las fotos base del seeder en `laravel/storage/app/public/imagenes/`;
  el empaquetador valida su presencia para que `/v1/imagenes/...` no responda 404.
- Despliegue PHP-only aprobado: Next.js se exporta como sitio estatico en `public_html/`, junto a
  `laravel/` como carpeta privada. El `index.php` publico carga Laravel desde su carpeta hermana;
  la web consulta la API en el mismo dominio y no necesita Node.js en Hostinger.
  `npm run package:hostinger` instala, valida y empaqueta ambas carpetas con `vendor/` de produccion
  y `.env` privado en `dist/` (ignorado por Git), listo para subir en un solo ZIP sin Composer en el
  servidor. La contraseña y `APP_KEY` permanecen fuera del repositorio. La subida y verificacion en
  Hostinger siguen pendientes.
- Créditos de las fotos ocultos (`siteConfig.showPhotoCredits`); reactivarlos antes de publicar.
- Plano de mesas: el cliente puede elegir mesa al reservar, el mesero al atender y el
  administrador marca en él las uniones. 41 pruebas del backend en SQLite y MySQL.
- Decisión: elegir mesa es opcional; el cliente solo une mesas si el grupo no cabe en una.
- Auditoría de cambios, ingresos y descargas de CV (tabla `auditorias`), visible en el panel
  del administrador. 39 pruebas del backend en SQLite.
- Postulación: confirmación en ventana emergente. Contraseñas con botón para mostrarlas.

## 2026-12-02
- `ReservasDemoSeeder` regenerado: 90 días con picos por día y hora (reemplaza el historial DEMO-).
- Logo, reportes con indicadores, gráficas y exportación a PDF; resumen con gráficas; casilla de
  aceptación de políticas. Historial inventado con `ReservasDemoSeeder` (códigos `DEMO-`).
  37 pruebas del backend en SQLite.
- Clientes sin reserva fuera de horario, textos formales en el flujo de reserva y página
  `/politicas` (borrador por revisar).
- P-15 y P-16: traspaso de mesa por el mesero y reubicación automática al marcar una avería.
  35 pruebas del backend en SQLite y MySQL.
- Decisión: solo se traspasa a mesas libres, sin intercambios ni correo; al cliente sentado lo
  mueve el mesero, no el sistema.
- *Estado de mesas*: administrador, mesero y cocinero marcan una mesa inoperativa; no se asigna y
  se listan las reservas afectadas.
- Reserva sin platos con adelanto por asiento (S/ 15, editable en *Cobro de reserva*) y retiro del
  aviso de pago simulado.
- Dirección, teléfono y mapa en la base de datos (`datos_local`), editables desde el panel.
  32 pruebas del backend en SQLite.
- Panel único `/admin` con menú lateral por rol (resumen, salón, cocina, carta, local y personas).
- Roles: cliente, mesero, cocinero y administrador.
- Reserva con platos y adelanto del 50% simulado; devolución simulada según la anticipación.
- Platos con precio obligatorio y nombre único. Precios actuales de ejemplo.
- Fotos de Wikimedia Commons ([créditos](../backend/database/seeders/imagenes/CREDITOS.md)),
  cambiables desde el panel. Favoritos del inicio tomados de la carta (3.8).
- 31 pruebas del backend en SQLite y MySQL; recorrido en Chrome.
- Desarrollo local en MySQL 8.0.30 (Laragon), base `rincon_criollo`, migrada y sembrada.
  25 pruebas del backend en MySQL y SQLite; carta e inicio de sesión probados contra MySQL.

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
| 2026-12-02 | Cuatro roles; recepción se reemplaza por mesero (reemplaza lo anterior) |
| 2026-12-02 | Reservar exige elegir platos y pagar el 50%, simulado (reemplaza "sin adelanto") |
| 2026-12-02 | Cancelar con 24 horas o más devuelve el adelanto; con menos se pierde. Si cancela el restaurante, se devuelve |
| 2026-12-02 | El desarrollo local pasa a MySQL; las pruebas siguen en SQLite en memoria |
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
