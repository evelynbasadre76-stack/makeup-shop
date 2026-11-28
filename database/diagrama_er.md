# Diagrama de la base de datos (12 tablas)

Puedes ver este diagrama pegando el bloque en https://mermaid.live

```mermaid
erDiagram
    USUARIOS ||--o{ VENTAS : registra
    USUARIOS ||--o{ MOVIMIENTOS_STOCK : realiza
    USUARIOS ||--o{ BITACORA : genera
    CATEGORIAS ||--o{ PRODUCTOS : agrupa
    PROVEEDORES ||--o{ PRODUCTOS : abastece
    CLIENTES ||--o{ PEDIDOS : hace
    CLIENTES ||--o{ VENTAS : compra
    METODOS_PAGO ||--o{ PEDIDOS : "se paga con"
    METODOS_PAGO ||--o{ VENTAS : "se paga con"
    PEDIDOS ||--o{ DETALLE_PEDIDOS : contiene
    PEDIDOS ||--o| VENTAS : "se convierte en"
    PRODUCTOS ||--o{ DETALLE_PEDIDOS : incluye
    PRODUCTOS ||--o{ DETALLE_VENTAS : incluye
    PRODUCTOS ||--o{ MOVIMIENTOS_STOCK : mueve
    VENTAS ||--o{ DETALLE_VENTAS : contiene
```

| N° | Tabla | Para qué sirve |
|----|-------|----------------|
| 1 | usuarios | Administradores y vendedores que entran al panel |
| 2 | categorias | Tipos de producto (labiales, rostro, ojos, skincare) |
| 3 | proveedores | Empresas que abastecen los productos |
| 4 | productos | Catálogo con precio, stock y foto |
| 5 | clientes | Personas que compran (en tienda o en línea) |
| 6 | metodos_pago | Efectivo, Yape, Plin, tarjeta, transferencia |
| 7 | pedidos | Pedidos hechos desde la tienda online |
| 8 | detalle_pedidos | Productos de cada pedido |
| 9 | ventas | Ventas del panel o pedidos confirmados |
| 10 | detalle_ventas | Productos de cada venta |
| 11 | movimientos_stock | Kardex: entradas y salidas de inventario |
| 12 | bitacora | Registro de las acciones del sistema |
