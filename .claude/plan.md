# Plan — pendiente

Aquí queda solo lo que falta. Lo terminado se borra y pasa a [hecho.md](hecho.md).

## Decisiones por confirmar
- [ ] D-8 ¿Trabajo académico o restaurante real? ¿Fecha de entrega?

## Fase 1 — Reglas y diseño
- [ ] 1.6 Maqueta del panel de administración

## Fase 2 — Base del proyecto y backend
- [ ] 2.1 Crear `backend/` (Laravel 13) con PHP 8.5, SQLite y Sanctum
- [ ] 2.2 `Core/` y `ModuleServiceProvider`
- [ ] 2.3 Migraciones y datos de ejemplo
- [ ] 2.4 Registro, login y roles (cliente, recepción, administrador)
- [ ] 2.5 Mesas, zonas y combinaciones
- [ ] 2.6 Disponibilidad y asignación de mesas, con pruebas
- [ ] 2.7 Reservas: crear, ver y cancelar

## Fase 3 — Frontend público y cliente
- [ ] 3.1 Instalar shadcn/ui (al construir los formularios)
- [ ] 3.2 Layout de ingreso y registro
- [ ] 3.3 Carta
- [ ] 3.4 Registro y login
- [ ] 3.7 Fotos, precios, dirección, teléfono y mapa reales en la página de inicio
- [ ] 3.5 Reserva por pasos y "Mis reservas"
- [ ] 3.6 Botón "Pagar" sin cobro real, con el aviso "Disponible próximamente"

## Fase 4 — Paneles
- [ ] 4.1 Recepción: reservas del día, plano, llegadas y clientes sin reserva
- [ ] 4.2 Administración: mesas, combinaciones, turnos, carta y reportes

## Fase 5 — Calidad y despliegue
- [ ] 5.1 Pasar a MySQL, ejecutar pruebas y probar reservas simultáneas
- [ ] 5.2 Auditoría Lighthouse y ajustes
- [ ] 5.3 Elegir hosting y desplegar

## Etapa posterior — Pagos reales
- [ ] P.1 Definir qué se cobra
- [ ] P.2 Comparar Culqi, Mercado Pago e Izipay (comisiones, Yape, modo de pruebas)
- [ ] P.3 Integrar en modo de pruebas con confirmación por webhook

## Notas técnicas
- PHP 8.5.12 de Laragon ya tiene SQLite activo. El PHP 8.4.13 que responde hoy en la terminal
  no lo tiene (`pdo_sqlite` comentado en `php.ini`): cambiar de versión en Laragon.
