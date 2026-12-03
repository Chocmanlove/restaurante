# Rincón Criollo — Web de restaurante

Web con landing, carta, registro, login, reservas con unión de mesas, pagos y paneles de
recepción y administración.

## Seguimiento
| Archivo | Contenido |
|---|---|
| [plan.md](plan.md) | Solo lo **pendiente** |
| [hecho.md](hecho.md) | Lo **terminado** y las decisiones tomadas |
| [propuestas.md](propuestas.md) | Ideas por evaluar |

## Estructura del repositorio
| Carpeta | Contenido |
|---|---|
| `frontend/` | Web en React con Next.js |
| `backend/` | API REST en Laravel |
| `.claude/` | Documentación del proyecto |

## Stack
| Elemento | Elección |
|---|---|
| Frontend | React con Next.js (renderizado en servidor), TypeScript estricto |
| Interfaz | Tailwind CSS + shadcn/ui |
| Backend | Laravel 13 + PHP 8.3 o superior, API REST bajo `/v1` |
| Autenticación | Laravel Sanctum |
| Base de datos | MySQL 8 (desarrollo); SQLite en memoria para las pruebas |
| Esquema | Solo migraciones de Laravel |

## Colores ("Ají y huacatay")
| Uso | Color |
|---|---|
| Rojo ají (principal) | `#9B2C1F` |
| Amarillo ají (fondo de acento, con texto café) | `#F2A900` |
| Verde huacatay | `#2F5D3A` |
| Crema (fondo) | `#FFF8EC` |
| Café (texto) | `#2B1D16` |

## Estilo visual
Moderno y sin aspecto cuadrado: secciones con esquinas amplias, botones en píldora, tarjetas con
`shadow-suave` y formas curvas decorativas hechas con CSS. Solo tema claro.

## Reglas del negocio
Ver [diseno/modelo-datos.md](diseno/modelo-datos.md). Reservar exige cuenta, pagar un adelanto
(simulado): 50% de los platos pedidos, o un monto por asiento si se pide en el local.

## Procedimiento de trabajo
1. Negocio antes que tecnología.
2. Al terminar una tarea: probarla, **borrarla de `plan.md`** y agregarla en `hecho.md` con la fecha.
3. Toda idea nueva se nombra como "Propuesta nueva", se anota en `propuestas.md` y no se
   implementa sin aprobación. Al aprobarse, pasa a `plan.md`.
4. El usuario viene de Laravel 9: explicar en la conversación lo nuevo que se use, verificado en la
   documentación oficial.

## Idioma: todo en español
- Tablas en plural y columnas, en español, `snake_case`, sin tildes ni `ñ` (`contrasena`).
- Modelos en singular y en español (`Mesa`, `Reserva`). **Cada modelo declara `$table`**, porque
  Laravel pluraliza con reglas del inglés (`Rol` buscaría `rols`).
- Columnas que Laravel espera en inglés se redefinen en el modelo:
  `CREATED_AT = 'creado_en'`, `UPDATED_AT = 'actualizado_en'`, `DELETED_AT = 'eliminado_en'`,
  `$authPasswordName = 'contrasena'`.
- En las relaciones se indican tabla intermedia y llaves foráneas cuando no coincidan.
- Rutas, mensajes, validaciones y nombres de dominio en español: `MesaController`,
  `ReservaService`. Los sufijos y carpetas de la arquitectura se mantienen (`Controller`,
  `Service`, `Modules/`).

## Cómo ejecutar
Requiere PHP 8.3 o superior, MySQL 8 y Node.js 22. Las pruebas usan además la extensión SQLite de PHP.
Antes de instalar: crear la base `rincon_criollo` y copiar `.env.example` a `.env`.

```bash
cd backend
composer install          # la primera vez, `.env.example` ya trae SEMILLA_CONTRASENA=xyz123456 (solo local):
composer setup            # instala, migra y carga los datos con los seeders
composer dev              # API en http://localhost:8000

cd frontend
npm install
npm run dev               # web en http://localhost:3000
```

Cuentas de prueba (solo desarrollo): `admin@rinconcriollo.test`,
`mesero@rinconcriollo.test` y `cocina@rinconcriollo.test`, con la contraseña de `SEMILLA_CONTRASENA`.
Los correos se escriben en `backend/storage/logs/laravel.log`.
Verificación: `composer check` (backend) y `npm run lint && npm run build` (frontend).

## Arquitectura backend: [Laravel] Module-based
Modelo de referencia: `d:\Personal\Taniguchi\2026\taninoti\.claude\diseno\arquitectura-laravel.md`.
Aquí no aplican la sincronización, el multiidioma ni los nombres en inglés.

```
backend/app/
├── Core/            # Auth, Database, Errors, Http/Middleware, Logging, Responses, Security, Support
├── Modules/
│   └── [Modulo]/
│       ├── Http/Controllers/
│       ├── Http/Requests/
│       ├── Services/
│       ├── Repositories/
│       ├── Contracts/
│       ├── Models/
│       ├── Mappers/
│       ├── DTOs/
│       ├── Errors/
│       └── routes.php
└── Providers/ModuleServiceProvider.php
```

Módulos: `Autenticacion`, `Mesas`, `Reservas`, `Carta`, `Postulaciones`, `Administracion`.
Las carpetas que un módulo no necesita no se crean. Las tablas que solo se administran se
declaran como un `RecursoCrud` en `Admin/` del módulo (motor en `Core/Crud`).

- Controller: recibe la petición validada, llama al servicio y devuelve `ApiResponse`.
- Service: lógica de negocio y transacciones; no conoce HTTP ni escribe consultas.
- Repository: única capa que usa Eloquent o Query Builder.
- Mapper: modelo → respuesta; nunca se devuelve el modelo ni el `id` numérico.
- Un módulo usa otro solo a través de sus `Contracts/`.
- `declare(strict_types=1);`, tipos completos, DTOs `readonly`, `env()` solo en `config/`.
- Nunca SQL específico de un motor: todo corre igual en SQLite y MySQL.
- Un cliente solo accede a sus propios datos; el usuario sale de la sesión, no de la petición.

## Arquitectura frontend: [React] Feature-based
Adaptación de la arquitectura Angular de las reglas globales, que aún no tiene versión React.

```
frontend/src/
├── app/             # rutas de Next.js: solo componen páginas de features
├── core/            # config, constants, cliente HTTP, servicios globales, utils
├── shared/          # components, hooks, models, utils
├── features/
│   └── [feature]/   # pages, components, services, models, hooks
├── layout/          # main-layout, header, footer
├── components/ui/   # componentes generados por shadcn/ui
├── lib/             # utilidades de shadcn/ui
└── styles/
```

- Componentes de servidor por defecto; `"use client"` solo donde haya interacción.
- `pages/` maneja datos y lógica; `components/` solo recibe propiedades.
- Sin `any`; interfaces en archivos `.model.ts`; archivos en `kebab-case`.
- Formularios con React Hook Form + Zod; estado local de React (sin estado global por ahora).
- Lighthouse: meta de 90 o más en móvil en las cuatro categorías, medido en producción.
