<?php
/**
 * Definición de rutas.
 *
 * Formato de URL:  /{segmento}/{acción}/{parámetros...}
 *   /producto              -> ProductoController::index()
 *   /producto/crear        -> ProductoController::crear()      (formulario)
 *   /producto/guardar      -> ProductoController::guardar()    (POST + CSRF)
 *   /producto/editar/5     -> ProductoController::editar(5)
 *   /producto/actualizar/5 -> ProductoController::actualizar(5) (POST + CSRF)
 *   /producto/eliminar/5   -> ProductoController::eliminar(5)  (POST + CSRF, solo admin)
 *
 * Cada segmento de la izquierda apunta a un controlador. Se aceptan los
 * nombres en plural (/productos) como alias. Todo lo que no esté aquí da 404.
 * El acceso por rol (admin / vendedor) se valida dentro de cada acción del controlador.
 */
return [
    // Tienda pública
    ''          => 'HomeController',
    'home'      => 'HomeController',
    'tienda'    => 'TiendaController',

    // Autenticación
    'auth'      => 'AuthController',

    // Panel de administración
    'dashboard' => 'DashboardController',
    'producto'  => 'ProductoController',
    'productos' => 'ProductoController',
    'categoria' => 'CategoriaController',
    'categorias'=> 'CategoriaController',
    'proveedor' => 'ProveedorController',
    'proveedores' => 'ProveedorController',
    'cliente'   => 'ClienteController',
    'clientes'  => 'ClienteController',
    'venta'     => 'VentaController',
    'ventas'    => 'VentaController',
    'pedido'    => 'PedidoController',
    'pedidos'   => 'PedidoController',
    'reporte'   => 'ReporteController',
    'reportes'  => 'ReporteController',

    // Solo administrador
    'usuario'    => 'UsuarioController',
    'usuarios'   => 'UsuarioController',
    'metodopago' => 'MetodopagoController',
    'bitacora'   => 'BitacoraController',
];
