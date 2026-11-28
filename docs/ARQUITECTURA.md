# Arquitectura del sistema

## Diagrama de despliegue
```mermaid
flowchart LR
    U[Usuario / navegador] -->|HTTPS 443| D[Dominio DuckDNS<br/>registro A]
    D --> EIP[Elastic IP]
    EIP --> SG{Security Group<br/>22 solo admin · 80 · 443}
    SG --> AP
    subgraph INST [EC2 Ubuntu 24.04 · t3.small]
        AP[Apache 2 + PHP 8.3] --> APP[Aplicación MVC<br/>public/index.php]
        APP --> DB[(MySQL 8<br/>solo localhost :3306)]
    end
    INST -->|backup diario| S3[(Amazon S3)]
    INST -.métricas.-> CW[CloudWatch + SNS<br/>alerta por correo]
```
Pega el bloque en https://mermaid.live para exportarlo como imagen para el PDF.

## Capas MVC
| Capa | Carpeta | Responsabilidad | No debe contener |
|---|---|---|---|
| Front controller | `public/index.php` | Arranque: autoload, `.env`, errores, sesión segura, router | Lógica de negocio |
| Router | `app/Core/App.php` + `routes/web.php` | Convierte la URL en Controlador + acción | SQL, HTML |
| Controlador | `app/Controllers/` | Recibe la petición, valida, llama a modelos, elige la vista | SQL, HTML |
| Modelo | `app/Models/` | Consultas PDO preparadas y reglas de negocio | HTML |
| Vista | `app/Views/` | Plantillas, layouts y partials | SQL, reglas de negocio |

## Ejemplo de ruta
`GET /producto/editar/5`
1. Apache (`public/.htaccess`) envía la petición a `public/index.php?url=producto/editar/5`.
2. `App` busca `producto` en `routes/web.php` → `ProductoController`.
3. Ejecuta `editar(5)`: exige sesión (`requireLogin`), pide el producto a `Producto::find(5)` (PDO preparado).
4. Llama a `view('productos/form', [...])` y la vista dibuja el HTML escapando con `htmlspecialchars`.

## Seguridad por capas
- **Red:** Security Group mínimo; MySQL no expuesto; SSH solo con clave desde la IP del administrador.
- **Servidor:** DocumentRoot en `public/` (código, `.env` y `database/` quedan fuera de la web); HTTPS con renovación automática.
- **Aplicación:** CSRF, PDO preparado, escape XSS, `password_hash`, sesiones seguras, roles, validación de uploads.
