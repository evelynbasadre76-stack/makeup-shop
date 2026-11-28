<?php
class PedidoController extends Controller {

    public function index() {
        $this->requireLogin();
        $permitidos = ['pendiente', 'confirmado', 'entregado', 'cancelado'];
        $estado = $_GET['estado'] ?? '';
        if (!in_array($estado, $permitidos, true)) { $estado = ''; }

        $modelo = $this->model('Pedido');
        $q      = $this->terminoBusqueda();
        $pag    = Paginator::make($modelo->contar($estado ?: null, $q), 10);
        $this->view('pedidos/index', [
            'titulo'  => 'Lista de pedidos',
            'menu'    => 'pedidos',
            'pedidos' => $modelo->buscar($estado ?: null, $q, $pag['porPagina'], $pag['offset']),
            'q'       => $q,
            'pag'     => $pag,
            'rutaListado' => 'pedido',
            'paramsUrl'   => ['q' => $q, 'estado' => $estado],
            'cuentas' => $modelo->contarPorEstado(),
            'estado'  => $estado,
        ]);
    }

    public function ver($id = 0) {
        $this->requireLogin();
        $modelo = $this->model('Pedido');
        $pedido = $modelo->find((int) $id);
        if (!$pedido) {
            $this->flash('danger', 'El pedido no existe.');
            $this->redirect('pedido');
        }
        $this->view('pedidos/ver', [
            'titulo'  => 'Pedido PED-' . str_pad($pedido['id'], 5, '0', STR_PAD_LEFT),
            'menu'    => 'pedidos',
            'pedido'  => $pedido,
            'detalle' => $modelo->detalle($pedido['id']),
            'csrf'    => $this->csrfToken(),
        ]);
    }

    // Confirmar = convertir el pedido en venta y descontar el stock
    public function confirmar($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('pedido/ver/' . $id);

        try {
            $ventaId = $this->model('Pedido')->confirmar($id, $this->usuarioId());
            $this->log('pedido_confirmar', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' → venta ' . $ventaId);
            $this->flash('success', 'Pedido confirmado. Se creó la venta N° ' . str_pad($ventaId, 5, '0', STR_PAD_LEFT) . ' y se descontó el stock.');
        } catch (PDOException $e) {
            $this->flash('danger', 'No se pudo confirmar el pedido por un error de base de datos.');
        } catch (Exception $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect('pedido/ver/' . $id);
    }

    public function cancelar($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('pedido/ver/' . $id);

        if ($this->model('Pedido')->cambiarEstado($id, 'pendiente', 'cancelado')) {
            $this->log('pedido_cancelar', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('success', 'Pedido cancelado.');
        } else {
            $this->flash('warning', 'Solo se pueden cancelar pedidos pendientes.');
        }
        $this->redirect('pedido/ver/' . $id);
    }

    public function entregar($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('pedido/ver/' . $id);

        if ($this->model('Pedido')->cambiarEstado($id, 'confirmado', 'entregado')) {
            $this->log('pedido_entregar', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('success', 'Pedido marcado como entregado.');
        } else {
            $this->flash('warning', 'Solo se pueden entregar pedidos confirmados.');
        }
        $this->redirect('pedido/ver/' . $id);
    }

    // El administrador revisó su app de Yape y el dinero llegó
    public function verificarpago($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('pedido/ver/' . $id);

        if ($this->model('Pedido')->cambiarPago($id, 'verificado')) {
            $this->log('pago_yape_verificado', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('success', 'Pago verificado. Ya puedes confirmar el pedido.');
        } else {
            $this->flash('warning', 'No se pudo cambiar el estado del pago de este pedido.');
        }
        $this->redirect('pedido/ver/' . $id);
    }

    // El pago no llegó o el código no coincide: el cliente podrá volver a enviarlo
    public function rechazarpago($id = 0) {
        $this->requireLogin();
        $id = (int) $id;
        $this->requirePost('pedido/ver/' . $id);

        if ($this->model('Pedido')->cambiarPago($id, 'rechazado')) {
            $this->log('pago_yape_rechazado', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT));
            $this->flash('warning', 'Pago rechazado. El cliente puede volver a enviar su comprobante.');
        } else {
            $this->flash('warning', 'No se pudo cambiar el estado del pago de este pedido.');
        }
        $this->redirect('pedido/ver/' . $id);
    }
}
