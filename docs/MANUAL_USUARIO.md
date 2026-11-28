# Manual breve de usuario

> Agrega una captura de pantalla en cada paso (carpeta `docs/capturas/`).

## Cliente (tienda pública, sin iniciar sesión)
1. Entra a la URL pública: se ve el **catálogo** de productos.
2. Pulsa **Agregar al carrito** en los productos que quieras y abre el **carrito**.
3. En **Finalizar pedido** completa tus datos y elige el método de pago.
4. Si eliges **Yape**: yapea el monto al número mostrado, escribe el N.º de operación y sube la captura. El pedido queda *Por verificar*.

## Administrador / Vendedor (panel)
1. Entra a `/auth/login` con tu correo y contraseña.
2. **Dashboard:** ventas del día, pedidos pendientes, stock bajo, producto estrella y mejor cliente.
3. **Productos / Categorías / Proveedores / Clientes:** usa el buscador y la paginación; crea, edita o elimina (eliminar es solo del administrador).
4. **Nueva venta:** agrega productos, elige cliente y método de pago, guarda (descuenta stock).
5. **Pedidos online:** revisa el pedido, **verifica el pago Yape** y confírmalo (crea la venta).
6. **Reportes** (solo admin): ventas por fechas, productos más vendidos, mejores clientes y kardex.
7. **Usuarios, Métodos de pago y Bitácora:** solo administrador.

## Permisos por rol
| Acción | Administrador | Vendedor |
|---|:-:|:-:|
| Ver dashboard, vender, ver pedidos | ✔ | ✔ |
| Crear y editar productos, clientes, proveedores, categorías | ✔ | ✔ |
| Eliminar registros / anular ventas | ✔ | ✘ |
| Reportes | ✔ | ✘ |
| Usuarios, métodos de pago, bitácora | ✔ | ✘ |
