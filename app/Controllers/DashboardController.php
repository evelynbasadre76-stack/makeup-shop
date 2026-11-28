<?php
class DashboardController extends Controller {
    public function index() {
        $this->requireLogin();

        $producto = $this->model('Producto');
        $venta    = $this->model('Venta');
        $reporte  = $this->model('Reporte');

        $this->view('dashboard/index', [
            'titulo'           => 'Dashboard',
            'menu'             => 'dashboard',
            'totalProductos'   => $producto->count(),
            'totalClientes'    => $this->model('Cliente')->count(),
            'ventasHoy'        => $venta->countHoy(),
            'totalHoy'         => $venta->totalHoy(),
            'totalVendido'     => $venta->totalVendido(),
            'bajoStock'        => $producto->countStockBajo(),
            'listaBajoStock'   => $producto->stockBajo(),
            'recientes'        => $venta->recientes(5),
            'pedidosPendientes'=> $this->model('Pedido')->countPendientes(),
            'listaPedidos'     => $this->model('Pedido')->pendientes(5),
            'estrella'         => $reporte->productoEstrella(),
            'mejorCliente'     => $reporte->mejorCliente(),
        ]);
    }
}
