<?php
class VentaController extends Controller {

    public function index() {
        $this->requireLogin();
        $modelo = $this->model('Venta');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($q), 10);
        $this->view('ventas/index', [
            'titulo' => 'Historial de ventas',
            'menu'   => 'ventas',
            'ventas' => $modelo->buscar($q, $pag['porPagina'], $pag['offset']),
            'q'      => $q,
            'pag'    => $pag,
            'rutaListado' => 'venta',
            'paramsUrl'   => ['q' => $q],
        ]);
    }

    public function nueva() {
        $this->requireLogin();
        $this->view('ventas/nueva', [
            'titulo'    => 'Nueva venta',
            'menu'      => 'venta_nueva',
            'productos' => $this->model('Producto')->catalogo(),
            'clientes'  => $this->model('Cliente')->all(),
            'metodos'   => $this->model('MetodoPago')->activos(),
            'csrf'      => $this->csrfToken(),
        ]);
    }

    public function guardar() {
        $this->requireLogin();
        $this->requirePost('venta/nueva');

        $ids   = $_POST['producto_id'] ?? [];
        $cants = $_POST['cantidad'] ?? [];
        $items = [];
        if (is_array($ids) && is_array($cants)) {
            foreach ($ids as $i => $pid) {
                $items[] = ['producto_id' => $pid, 'cantidad' => $cants[$i] ?? 0];
            }
        }
        $clienteId = (int) ($_POST['cliente_id'] ?? 0);
        $metodoId  = (int) ($_POST['metodo_pago_id'] ?? 0);

        try {
            $id = $this->model('Venta')->crear($clienteId, $this->usuarioId(), $items, $metodoId);
            $this->log('venta_crear', 'Venta N° ' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('success', 'Venta registrada correctamente.');
            $this->redirect('venta/ver/' . $id);
        } catch (PDOException $e) {
            $this->flash('danger', 'No se pudo registrar la venta por un error de base de datos.');
            $this->redirect('venta/nueva');
        } catch (Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('venta/nueva');
        }
    }

    public function ver($id = 0) {
        $this->requireLogin();
        $modelo = $this->model('Venta');
        $venta = $modelo->find((int) $id);
        if (!$venta) {
            $this->flash('danger', 'La venta no existe.');
            $this->redirect('venta');
        }
        $this->view('ventas/ver', [
            'titulo'  => 'Venta N° ' . str_pad($venta['id'], 5, '0', STR_PAD_LEFT),
            'menu'    => 'ventas',
            'venta'   => $venta,
            'detalle' => $modelo->detalle($venta['id']),
            'csrf'    => $this->csrfToken(),
        ]);
    }

    // Solo el administrador puede anular. Devuelve el stock.
    public function anular($id = 0) {
        $this->requireRole('admin');
        $id = (int) $id;
        $this->requirePost('venta/ver/' . $id);

        try {
            $this->model('Venta')->anular($id, $this->usuarioId());
            $this->log('venta_anular', 'Venta N° ' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('success', 'Venta anulada. El stock se devolvió al inventario.');
        } catch (PDOException $e) {
            $this->flash('danger', 'No se pudo anular la venta por un error de base de datos.');
        } catch (Exception $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect('venta/ver/' . $id);
    }
}
