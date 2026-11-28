# Diccionario de datos

Base de datos `makeup_shop_cloud` — 12 tablas (generado desde `database/makeup_shop_cloud.sql`).

Diagrama entidad-relación: ver [`database/diagrama_er.md`](../database/diagrama_er.md).

## usuarios
Administradores y vendedores que entran al panel

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| nombre | `VARCHAR(100)` | NOT NULL |  |
| email | `VARCHAR(100)` | NOT NULL, UNIQUE |  |
| password | `VARCHAR(255)` | NOT NULL |  |
| rol | `ENUM('admin','vendedor')` | NOT NULL, DEFAULT 'vendedor' |  |
| estado | `TINYINT` | NOT NULL, DEFAULT 1 |  |
| creado_en | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP |  |

## categorias
Tipos de producto

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| nombre | `VARCHAR(80)` | NOT NULL |  |
| estado | `TINYINT` | NOT NULL, DEFAULT 1 |  |

## proveedores
Empresas que abastecen los productos

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| nombre | `VARCHAR(120)` | NOT NULL |  |
| ruc | `VARCHAR(11)` |  |  |
| telefono | `VARCHAR(20)` |  |  |
| email | `VARCHAR(100)` |  |  |
| direccion | `VARCHAR(200)` |  |  |
| estado | `TINYINT` | NOT NULL, DEFAULT 1 |  |

## productos
Catálogo con precio, stock y foto

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| categoria_id | `INT` | NOT NULL | FK → categorias.id |
| proveedor_id | `INT` |  | FK → proveedores.id |
| nombre | `VARCHAR(120)` | NOT NULL |  |
| marca | `VARCHAR(80)` |  |  |
| descripcion | `TEXT` |  |  |
| precio | `DECIMAL(10,2)` | NOT NULL |  |
| stock | `INT` | NOT NULL, DEFAULT 0 |  |
| imagen | `VARCHAR(255)` |  |  |
| estado | `TINYINT` | NOT NULL, DEFAULT 1 |  |

## clientes
Personas que compran (tienda o panel)

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| nombre | `VARCHAR(120)` | NOT NULL |  |
| documento | `VARCHAR(20)` |  |  |
| telefono | `VARCHAR(20)` |  |  |
| email | `VARCHAR(100)` |  |  |
| direccion | `VARCHAR(200)` |  |  |
| creado_en | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP |  |

## metodos_pago
Efectivo, Yape, Plin, tarjeta, transferencia

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| nombre | `VARCHAR(60)` | NOT NULL |  |
| descripcion | `VARCHAR(200)` |  |  |
| estado | `TINYINT` | NOT NULL, DEFAULT 1 |  |

## pedidos
Pedidos de la tienda online

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| cliente_id | `INT` | NOT NULL | FK → clientes.id |
| metodo_pago_id | `INT` | NOT NULL | FK → metodos_pago.id |
| fecha | `DATETIME` | DEFAULT CURRENT_TIMESTAMP |  |
| estado | `ENUM('pendiente','confirmado','entregado','cancelado')` | NOT NULL, DEFAULT 'pendiente' |  |
| direccion_entrega | `VARCHAR(255)` |  |  |
| notas | `VARCHAR(255)` |  |  |
| total | `DECIMAL(10,2)` | NOT NULL |  |
| pago_estado | `ENUM('no_aplica','pendiente','por_verificar','verificado','rechazado')` | NOT NULL, DEFAULT 'no_aplica' |  |
| pago_referencia | `VARCHAR(30)` |  |  |
| pago_comprobante | `VARCHAR(255)` |  |  |

## detalle_pedidos
Productos de cada pedido

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| pedido_id | `INT` | NOT NULL | FK → pedidos.id |
| producto_id | `INT` | NOT NULL | FK → productos.id |
| cantidad | `INT` | NOT NULL |  |
| precio_unitario | `DECIMAL(10,2)` | NOT NULL |  |
| subtotal | `DECIMAL(10,2)` | NOT NULL |  |

## ventas
Ventas del panel o pedidos confirmados

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| cliente_id | `INT` |  | FK → clientes.id |
| usuario_id | `INT` | NOT NULL | FK → usuarios.id |
| metodo_pago_id | `INT` | NOT NULL | FK → metodos_pago.id |
| pedido_id | `INT` |  | FK → pedidos.id |
| fecha | `DATETIME` | DEFAULT CURRENT_TIMESTAMP |  |
| total | `DECIMAL(10,2)` | NOT NULL |  |
| estado | `ENUM('completada','anulada')` | NOT NULL, DEFAULT 'completada' |  |

## detalle_ventas
Productos de cada venta

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| venta_id | `INT` | NOT NULL | FK → ventas.id |
| producto_id | `INT` | NOT NULL | FK → productos.id |
| cantidad | `INT` | NOT NULL |  |
| precio_unitario | `DECIMAL(10,2)` | NOT NULL |  |
| subtotal | `DECIMAL(10,2)` | NOT NULL |  |

## movimientos_stock
Kardex: entradas y salidas de inventario

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| producto_id | `INT` | NOT NULL | FK → productos.id |
| usuario_id | `INT` |  | FK → usuarios.id |
| tipo | `ENUM('entrada','salida')` | NOT NULL |  |
| cantidad | `INT` | NOT NULL |  |
| motivo | `VARCHAR(150)` |  |  |
| referencia | `VARCHAR(30)` |  |  |
| referencia_id | `INT` |  |  |
| stock_resultante | `INT` |  |  |
| fecha | `DATETIME` | DEFAULT CURRENT_TIMESTAMP |  |

## bitacora
Registro de acciones del sistema

| Campo | Tipo | Restricciones | Relación |
|---|---|---|---|
| id | `INT` | PK, AUTO_INCREMENT |  |
| usuario_id | `INT` |  | FK → usuarios.id |
| accion | `VARCHAR(50)` | NOT NULL |  |
| detalle | `VARCHAR(255)` |  |  |
| ip | `VARCHAR(45)` |  |  |
| fecha | `DATETIME` | DEFAULT CURRENT_TIMESTAMP |  |
