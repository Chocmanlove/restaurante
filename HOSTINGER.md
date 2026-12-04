# Despliegue PHP-only en Hostinger

El ZIP generado contiene `laravel/` para la aplicacion privada y `public_html/` como raiz publica.
Incluye `vendor/`, el `.env` de produccion y la vista estatica; se puede subir como un solo archivo
y extraer en Hostinger. En el servidor no se necesita Composer ni Node.js. Node.js 22 o superior y
Composer se usan solo en el equipo que construye el paquete.

## Generar el paquete

Desde la raiz del repositorio, en Windows:

```powershell
npm run package:hostinger
```

El script instala y valida el frontend, instala en una carpeta temporal las dependencias PHP de
produccion con Composer y genera la exportacion estatica. Crea `restaurante-hostinger-produccion.zip`
con dos carpetas hermanas: `laravel/` (incluye `vendor/` y `.env`) y `public_html/`. El archivo queda
en `dist/`, ignorado por Git. La carpeta `frontend/` permanece en el repositorio como codigo fuente.

El `.env` del ZIP se genera desde `backend/.env.hostinger`, que Git ignora; el empaquetador fuerza
MySQL y produccion, y crea una `APP_KEY` una sola vez si falta. El ZIP contiene credenciales privadas:
no lo compartas, no lo publiques y no lo extraigas dentro de `public_html/`. No incluye registros,
archivos subidos por administradores ni un volcado de la base de datos (ya importada). Incluye las
imagenes base del seeder en `laravel/storage/app/public/imagenes/`, necesarias para servir rutas como
`/v1/imagenes/portada.jpg`.

## Requisitos del servidor

- PHP 8.3 o superior y la extension `pdo_mysql`.
- MySQL 8.
- Apache con `mod_rewrite` y `.htaccess` habilitado.

Composer y Node.js 22 o superior se requieren unicamente en el equipo que genera el ZIP.

`public_html/` debe seguir siendo la raiz publica del dominio. Su `index.php` ya esta adaptado para
cargar Laravel desde la carpeta hermana `laravel/`; el `.htaccess` sirve primero los archivos
estaticos y envia rutas como `/v1` y `/sanctum` al backend. Las direcciones publicas permanecen
iguales: `/`, `/carta/`, `/ingresar/`, etc. El navegador consulta la API en el mismo dominio, sin
`API_URL` ni proxy Node.

## Subir y configurar

1. Haz una copia de seguridad de la base de datos, el `.env` actual y `storage/`.
2. Antes de generar el ZIP, comprueba que `backend/.env.hostinger` tenga los datos de MySQL
   correctos. Para este hosting, `DB_HOST=localhost`. El empaquetador establece
   `DB_CONNECTION=mysql`, `APP_ENV=production`,
   `APP_DEBUG=false`, el dominio y los ajustes de Sanctum. Si falta `APP_KEY`, genera una al
   empaquetar y la conserva en el archivo local ignorado para siguientes paquetes.
3. Sube **un solo ZIP** a la carpeta que contiene `public_html/` (por ejemplo, la carpeta del
   dominio en `domains/`) usando FTPS/SFTP o el administrador de archivos. Extraelo ahi, no dentro
   de `public_html/`. Deben quedar `laravel/` y `public_html/` como carpetas hermanas. El `.env`
   queda dentro de `laravel/`, fuera de la raiz publica. No uses FTP sin cifrar porque el ZIP contiene
   credenciales.
4. Si importaste una copia completa de la base de datos generada con esta misma version del
   proyecto, no vuelvas a sembrar datos ni ejecutes migraciones innecesarias. Si el esquema es de
   una version anterior, respalda la base y aplica solo las migraciones que falten.
5. Verifica que Laravel pueda escribir en `laravel/storage/` y `laravel/bootstrap/cache/`.

No se ejecuta `composer install` en Hostinger: las dependencias PHP ya vienen dentro del ZIP.
Tampoco ejecutes `composer setup` ni `php artisan db:seed` en produccion; cargan datos de
demostracion.

## Comprobacion

La portada debe abrir en `/` y las paginas en sus rutas habituales. `GET /up`,
`GET /v1/carta`, `GET /v1/imagenes/portada.jpg` y `GET /sanctum/csrf-cookie` deben responder sin
error. Luego prueba el formulario de ingreso con una cuenta existente; `/v1/sesion` requiere POST y
abrirlo directamente con GET no prueba el inicio de sesion. Si falla, revisa
`laravel/storage/logs/laravel.log` sin compartir `.env`, cookies ni contrasenas.
