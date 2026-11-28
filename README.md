# Makeup Shop — Sistema de ventas de maquillaje (PHP + MVC)

Proyecto final de **Servicios Cloud**: aplicación web PHP con arquitectura MVC, base de datos MySQL,
desplegada en **AWS EC2 (Ubuntu 24.04)** con dominio, HTTPS (Let's Encrypt), respaldos en S3 y monitoreo con CloudWatch.

- **URL pública:** _(se completa cuando esté el dominio)_
- **Repositorio:** https://github.com/evelynbasadre76-stack/makeup-shop
- **Integrantes:**
  - Nombre Apellido Evelyn Lizbeth Canazas Mamani
  - Nombre Apellido Joselin Jezebel Vilca Mamani
- **Docente:** Jhoan Benito Chite Quispe
- **Grupo:** Plataformas

## Credenciales de prueba
| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | admin@makeup.com | Admin123 |
| Vendedor | vendedor@makeup.com | Vendedor123 |

Acceso al panel: `/auth/login`. La tienda pública está en `/`.

## Arquitectura (MVC)
```
makeup-shop/
├── public/                 # ÚNICA carpeta expuesta por el servidor web (DocumentRoot)
│   ├── index.php           # front controller: único punto de entrada
│   ├── .htaccess           # envía todas las rutas a index.php
│   └── assets/             # css, imágenes (productos, comprobantes, QR)
├── app/
│   ├── Controllers/        # reciben la petición, validan, llaman a modelos y devuelven una vista
│   ├── Models/             # acceso a datos con PDO + sentencias preparadas y reglas de negocio
│   ├── Views/              # plantillas, layouts y partials (sin SQL ni lógica de negocio)
│   └── Core/               # App (router), Controller, Model, Database, Autoloader, Env, Logger, Paginator
├── config/config.php       # configuración centralizada (lee variables del .env)
├── routes/web.php          # definición de rutas (segmento de URL → controlador)
├── storage/logs/           # logs de la aplicación y de PHP
├── database/               # script .sql con datos de prueba y diagrama ER
├── deploy/                 # vhost de Apache, scripts de servidor, backup/restore, cron, CloudWatch
├── docs/                   # arquitectura, despliegue, diccionario de datos, RPO/RTO, manual, evidencias
├── composer.json           # autoload opcional (classmap)
├── .env.example            # variables de entorno (el .env real NO se sube)
└── README.md
```
Flujo de una petición: **Usuario → dominio → EC2 → Apache → `public/index.php` → Router (`routes/web.php`) → Controlador → Modelo (PDO) → MySQL → Vista → respuesta**.

- **Autoload:** `app/Core/Autoloader.php` (autoloader propio, documentado). No hay `require` manual de clases. Si ejecutas `composer install` también se usa el autoload de Composer.
- **Rutas:** `/{segmento}/{acción}/{parámetros}`; p. ej. `/producto/editar/5` → `ProductoController::editar(5)`. Los segmentos permitidos están en `routes/web.php` (también en plural: `/productos`).
- **Errores:** páginas 403, 404 y 500 personalizadas (`app/Views/errors/`); los errores se registran en `storage/logs/`.

## Funcionalidades
- Autenticación con `password_hash` / `password_verify`, cierre de sesión y sesión segura (ID regenerado al iniciar sesión, cookie HttpOnly + Secure + SameSite).
- Roles **administrador** y **vendedor** con control de acceso por ruta y por acción.
- CRUD de productos, categorías, proveedores y clientes (entidades relacionadas), ventas, pedidos online, usuarios y métodos de pago.
- Listados con **búsqueda y paginación** (productos, categorías, proveedores, clientes, ventas y pedidos).
- Dashboard con indicadores, reportes (ventas por fechas, productos más vendidos, mejores clientes, kardex), bitácora.
- Tienda pública con carrito, checkout y **pago con Yape** (verificación manual por el administrador).
- Validación en el servidor, diseño responsivo (AdminLTE/Bootstrap).

## Seguridad aplicada
Contraseñas con `password_hash` · consultas preparadas (PDO) · token **CSRF** en todos los formularios POST · escape de salida con `htmlspecialchars` · sesiones seguras · control de acceso por rol · credenciales en `.env` (fuera del repo y fuera de `public/`) · validación de archivos subidos (tipo y tamaño, carpetas sin ejecución de scripts) · errores sin detalles técnicos para el visitante.

## Variables de entorno (`.env`)
| Variable | Descripción |
|---|---|
| `APP_URL` | URL pública con https (vacía en local) |
| `APP_NAME` | Nombre de la tienda |
| `APP_DEBUG` | `true` solo en desarrollo |
| `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | Conexión a MySQL (usuario dedicado, no root) |
| `YAPE_NUMERO`, `YAPE_TITULAR` | Datos de Yape del negocio |

## Instalación local (XAMPP / Laragon)
1. Copia la carpeta a `htdocs` (XAMPP) o `www` (Laragon).
2. Copia `.env.example` a `.env` y ajusta `DB_USER`/`DB_PASS` (en XAMPP: `root` y vacío).
3. En phpMyAdmin importa `database/makeup_shop_cloud.sql` (crea la base y los datos de prueba).
4. Abre `http://localhost/makeup-shop/` (en Laragon: `http://makeup-shop.test/`).

## Despliegue en AWS
Guía completa paso a paso en [`docs/DESPLIEGUE_AWS.md`](docs/DESPLIEGUE_AWS.md). Resumen:
1. EC2 Ubuntu 24.04 `t3.small`, gp3 20–30 GiB, Elastic IP, Security Group (22 solo tu IP, 80, 443).
2. `bash deploy/setup-servidor.sh` (Apache, PHP, MySQL, certbot).
3. Base de datos con usuario dedicado + importar `database/makeup_shop_cloud.sql`.
4. Copiar el proyecto a `/var/www/makeup-shop`, crear `.env`, vhost con `DocumentRoot /var/www/makeup-shop/public`.
5. DuckDNS + `certbot --apache --redirect` para HTTPS.
6. Backups (`deploy/backup.sh` + cron + S3) y alarma en CloudWatch (`deploy/monitoreo-cloudwatch.md`).

## Documentación
- [Arquitectura](docs/ARQUITECTURA.md) · [Diccionario de datos](docs/DICCIONARIO_DATOS.md) · [Diagrama ER](database/diagrama_er.md)
- [Despliegue en AWS](docs/DESPLIEGUE_AWS.md) · [Respaldo, RPO y RTO](docs/RESPALDO_RPO_RTO.md)
- [Manual de usuario](docs/MANUAL_USUARIO.md) · [Lista de evidencias](docs/EVIDENCIAS.md)

## Créditos y librerías
AdminLTE 3.2, Bootstrap 4.6, jQuery 3.6 y Font Awesome 5 (por CDN). El código de la aplicación es original.
