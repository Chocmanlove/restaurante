# Plan — pendiente

Aquí queda solo lo que falta. Lo terminado se borra y pasa a [hecho.md](hecho.md).

## Decisiones por confirmar
- [ ] D-8 ¿Trabajo académico o restaurante real? ¿Fecha de entrega?

## Contenido real
- [ ] 3.9 Completar el último párrafo de la reseña: el texto llegó cortado después de "que forman"
- [ ] 3.7 Fotos propias y precios reales; escribir dirección, teléfono y mapa en el panel

## Fase 5 — Calidad y despliegue
- [ ] 5.2 Volver a medir Lighthouse con fotos y mapa, y en el servidor final
- [ ] 5.3 Subir el paquete PHP-only a Hostinger, mantener `public_html/` como raiz publica y
  `laravel/` como carpeta hermana privada; verificar ingreso, Sanctum y MySQL en produccion
- [ ] 5.5 Antes de publicar: usar fotos propias o volver a mostrar los créditos (`showPhotoCredits`)
- [ ] 5.4 Al desplegar: configurar proxies de confianza en Laravel (hoy el límite de peticiones
  vería a todos los visitantes con la IP del servidor web), correo SMTP, `APP_DEBUG=false` y HTTPS

## Etapa posterior — Pagos reales
- [ ] P.1 Definir qué se cobra
- [ ] P.2 Comparar Culqi, Mercado Pago e Izipay (comisiones, Yape, modo de pruebas)
- [ ] P.3 Integrar en modo de pruebas con confirmación por webhook
