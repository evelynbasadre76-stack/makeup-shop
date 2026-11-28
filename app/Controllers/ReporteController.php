<?php
class ReporteController extends Controller {

    public function index() {
        $this->redirect('reporte/ventas');
    }

    // Reporte de ventas por rango de fechas
    public function ventas() {
        $this->requireRole('admin');
        $desde = $this->fechaGet('desde', date('Y-m-d', strtotime('-30 days')));
        $hasta = $this->fechaGet('hasta', date('Y-m-d'));
        if ($desde > $hasta) { list($desde, $hasta) = [$hasta, $desde]; }

        $r = $this->model('Reporte');
        $this->view('reportes/ventas', [
            'titulo'     => 'Reporte de ventas',
            'menu'       => 'rep_ventas',
            'desde'      => $desde,
            'hasta'      => $hasta,
            'resumen'    => $r->resumen($desde, $hasta),
            'porDia'     => $r->ventasPorDia($desde, $hasta),
            'porMetodo'  => $r->porMetodoPago($desde, $hasta),
            'listado'    => $r->listadoVentas($desde, $hasta),
        ]);
    }

    // Productos más vendidos
    public function productos() {
        $this->requireRole('admin');
        $desde = $this->fechaGet('desde', date('Y-m-d', strtotime('-90 days')));
        $hasta = $this->fechaGet('hasta', date('Y-m-d'));
        if ($desde > $hasta) { list($desde, $hasta) = [$hasta, $desde]; }

        $this->view('reportes/productos', [
            'titulo'    => 'Productos más vendidos',
            'menu'      => 'rep_productos',
            'desde'     => $desde,
            'hasta'     => $hasta,
            'productos' => $this->model('Reporte')->masVendidos($desde, $hasta, 10),
        ]);
    }

    // Clientes que más compraron
    public function clientes() {
        $this->requireRole('admin');
        $desde = $this->fechaGet('desde', date('Y-m-d', strtotime('-90 days')));
        $hasta = $this->fechaGet('hasta', date('Y-m-d'));
        if ($desde > $hasta) { list($desde, $hasta) = [$hasta, $desde]; }

        $this->view('reportes/clientes', [
            'titulo'   => 'Clientes que más compraron',
            'menu'     => 'rep_clientes',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'clientes' => $this->model('Reporte')->mejoresClientes($desde, $hasta, 10),
        ]);
    }

    // Kardex: movimientos de inventario
    public function kardex() {
        $this->requireRole('admin');
        $productoId = (int) ($_GET['producto'] ?? 0);
        $this->view('reportes/kardex', [
            'titulo'      => 'Movimientos de inventario (kardex)',
            'menu'        => 'kardex',
            'productoId'  => $productoId,
            'productos'   => $this->model('Producto')->all(),
            'movimientos' => $this->model('Reporte')->kardex($productoId, 300),
        ]);
    }
}
