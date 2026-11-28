<?php
// Carrito de compras y pedidos de la tienda pública
class TiendaController extends Controller {

    // Convierte lo guardado en sesión en líneas con datos reales de la base de datos.
    // Quita del carrito los productos que ya no están disponibles y ajusta las cantidades al stock.
    private function resolverCarrito() {
        $carrito = $_SESSION['carrito'] ?? [];
        if (!$carrito) { return [[], 0]; }

        $productos = $this->model('Producto')->porIds(array_keys($carrito));
        $lineas = [];
        $total = 0;
        $nuevo = [];
        foreach ($carrito as $id => $cant) {
            $id = (int) $id;
            if (!isset($productos[$id]) || (int) $productos[$id]['stock'] <= 0) { continue; }
            $p = $productos[$id];
            $cant = max(1, min((int) $cant, (int) $p['stock']));
            $subtotal = round($p['precio'] * $cant, 2);
            $lineas[] = ['producto' => $p, 'cantidad' => $cant, 'subtotal' => $subtotal];
            $total += $subtotal;
            $nuevo[$id] = $cant;
        }
        $_SESSION['carrito'] = $nuevo;
        return [$lineas, $total];
    }

    public function agregar() {
        $this->requirePost('');
        $id   = (int) ($_POST['producto_id'] ?? 0);
        $cant = max(1, (int) ($_POST['cantidad'] ?? 1));

        $productos = $this->model('Producto')->porIds([$id]);
        if (!isset($productos[$id]) || (int) $productos[$id]['stock'] <= 0) {
            $this->flash('danger', 'Ese producto ya no está disponible.');
            $this->redirect('');
        }
        $p = $productos[$id];

        $nueva = ($_SESSION['carrito'][$id] ?? 0) + $cant;
        if ($nueva > (int) $p['stock']) {
            $nueva = (int) $p['stock'];
            $this->flash('warning', 'Solo hay ' . (int) $p['stock'] . ' unidades disponibles de "' . $p['nombre'] . '".');
        } else {
            $this->flash('success', '"' . $p['nombre'] . '" se agregó al carrito.');
        }
        $_SESSION['carrito'][$id] = $nueva;
        $this->redirect('');
    }

    public function carrito() {
        list($lineas, $total) = $this->resolverCarrito();
        $this->view('tienda/carrito', [
            'titulo'  => 'Mi carrito',
            'lineas'  => $lineas,
            'total'   => $total,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    public function actualizar() {
        $this->requirePost('tienda/carrito');
        $cantidades = $_POST['cantidad'] ?? [];
        if (is_array($cantidades)) {
            foreach ($cantidades as $id => $cant) {
                $id = (int) $id;
                $cant = (int) $cant;
                if (!isset($_SESSION['carrito'][$id])) { continue; }
                if ($cant <= 0) {
                    unset($_SESSION['carrito'][$id]);
                } else {
                    $_SESSION['carrito'][$id] = $cant;     // resolverCarrito() lo limita al stock
                }
            }
        }
        $this->flash('success', 'Carrito actualizado.');
        $this->redirect('tienda/carrito');
    }

    public function quitar($id = 0) {
        $this->requirePost('tienda/carrito');
        unset($_SESSION['carrito'][(int) $id]);
        $this->flash('success', 'Producto quitado del carrito.');
        $this->redirect('tienda/carrito');
    }

    public function vaciar() {
        $this->requirePost('tienda/carrito');
        $_SESSION['carrito'] = [];
        $this->flash('success', 'Carrito vaciado.');
        $this->redirect('tienda/carrito');
    }

    public function checkout() {
        list($lineas, $total) = $this->resolverCarrito();
        if (!$lineas) {
            $this->flash('warning', 'Tu carrito está vacío.');
            $this->redirect('tienda/carrito');
        }
        $this->formulario($lineas, $total, ['nombre' => '', 'documento' => '', 'telefono' => '', 'email' => '',
                                            'direccion' => '', 'notas' => '', 'metodo_pago_id' => ''], []);
    }

    public function confirmar() {
        $this->requirePost('tienda/checkout');
        list($lineas, $total) = $this->resolverCarrito();
        if (!$lineas) {
            $this->flash('warning', 'Tu carrito está vacío.');
            $this->redirect('tienda/carrito');
        }

        $d = [
            'nombre'         => trim($_POST['nombre'] ?? ''),
            'documento'      => trim($_POST['documento'] ?? ''),
            'telefono'       => trim($_POST['telefono'] ?? ''),
            'email'          => trim($_POST['email'] ?? ''),
            'direccion'      => trim($_POST['direccion'] ?? ''),
            'notas'          => trim($_POST['notas'] ?? ''),
            'metodo_pago_id' => (int) ($_POST['metodo_pago_id'] ?? 0),
        ];

        $errores = [];
        if ($d['nombre'] === '') {
            $errores[] = 'Escribe tu nombre completo.';
        }
        if ($d['documento'] !== '' && !preg_match('/^(\d{8}|\d{11})$/', $d['documento'])) {
            $errores[] = 'El documento debe tener 8 dígitos (DNI) u 11 dígitos (RUC).';
        }
        if (!preg_match('/^[0-9+\- ]{6,15}$/', $d['telefono'])) {
            $errores[] = 'Escribe un teléfono válido para poder contactarte.';
        }
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no tiene un formato válido.';
        }
        if (strlen($d['direccion']) < 5) {
            $errores[] = 'Escribe la dirección de entrega.';
        }
        if ($d['metodo_pago_id'] <= 0) {
            $errores[] = 'Elige un método de pago.';
        }
        if ($errores) {
            $this->formulario($lineas, $total, $d, $errores);
            return;
        }

        $items = [];
        foreach ($lineas as $l) {
            $items[] = ['producto_id' => $l['producto']['id'], 'cantidad' => $l['cantidad']];
        }

        $esYape = false;
        try {
            $clienteId = $this->model('Cliente')->buscarOCrear([
                'nombre'    => $d['nombre'],
                'documento' => $d['documento'],
                'telefono'  => $d['telefono'],
                'email'     => $d['email'],
                'direccion' => $d['direccion'],
            ]);
            $esYape = $this->model('MetodoPago')->esYapeId($d['metodo_pago_id']);
            $pedidoId = $this->model('Pedido')->crear($clienteId, $d['metodo_pago_id'], $d['direccion'], $d['notas'], $items,
                                                      $esYape ? 'pendiente' : 'no_aplica');
        } catch (PDOException $e) {
            $this->formulario($lineas, $total, $d, ['No se pudo registrar el pedido por un error de base de datos.']);
            return;
        } catch (Exception $e) {
            $this->formulario($lineas, $total, $d, [$e->getMessage()]);
            return;
        }

        $this->log('pedido_tienda', 'Nuevo pedido PED-' . str_pad($pedidoId, 5, '0', STR_PAD_LEFT) . ' de ' . $d['nombre']);
        $_SESSION['carrito'] = [];
        $_SESSION['ultimo_pedido'] = $pedidoId;
        $this->redirect($esYape ? 'tienda/pago/' . $pedidoId : 'tienda/gracias/' . $pedidoId);
    }

    // ---------- Pago con Yape ----------

    // Pantalla con el monto, número Yape y QR. Solo la ve quien acaba de hacer el pedido.
    public function pago($id = 0) {
        $id = (int) $id;
        $pedido = $this->pedidoDelVisitante($id);
        if ($pedido['pago_estado'] === 'no_aplica' || $pedido['estado'] !== 'pendiente') {
            $this->redirect('tienda/gracias/' . $id);
        }
        $this->view('tienda/pago', [
            'titulo'  => 'Pagar con Yape',
            'pedido'  => $pedido,
            'csrf'    => $this->csrfToken(),
            'errores' => [],
        ]);
    }

    // El cliente envía el código de operación de Yape y, si quiere, la captura del pago
    public function enviarpago($id = 0) {
        $id = (int) $id;
        $this->requirePost('tienda/pago/' . $id);
        $pedido = $this->pedidoDelVisitante($id);
        if ($pedido['pago_estado'] === 'no_aplica' || $pedido['estado'] !== 'pendiente') {
            $this->redirect('tienda/gracias/' . $id);
        }

        $ref = trim($_POST['referencia'] ?? '');
        $errores = [];
        if (!preg_match('/^[0-9]{3,20}$/', $ref)) {
            $errores[] = 'Escribe el número de operación de tu Yape (solo números). Lo ves en el comprobante de la app.';
        }

        $archivo = null;
        if (!empty($_FILES['comprobante']['name']) && $_FILES['comprobante']['error'] !== UPLOAD_ERR_NO_FILE) {
            list($archivo, $errorImg) = $this->guardarComprobante($_FILES['comprobante']);
            if ($errorImg) { $errores[] = $errorImg; }
        }

        if ($errores) {
            $this->view('tienda/pago', [
                'titulo'  => 'Pagar con Yape',
                'pedido'  => $pedido,
                'csrf'    => $this->csrfToken(),
                'errores' => $errores,
            ]);
            return;
        }

        try {
            $ok = $this->model('Pedido')->registrarPagoYape($id, $ref, $archivo);
        } catch (PDOException $e) {
            $ok = false;
        }
        if (!$ok) {
            $this->flash('danger', 'No se pudo registrar tu pago. Intenta de nuevo.');
            $this->redirect('tienda/pago/' . $id);
        }
        $this->log('pago_yape_enviado', 'Pedido PED-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' operación ' . $ref);
        $this->flash('success', 'Recibimos tu pago. Lo verificaremos y te confirmaremos el pedido.');
        $this->redirect('tienda/gracias/' . $id);
    }

    // Devuelve el pedido solo si es el que este visitante acaba de hacer
    private function pedidoDelVisitante($id) {
        if (($_SESSION['ultimo_pedido'] ?? 0) !== $id) {
            $this->redirect('');
        }
        $pedido = $this->model('Pedido')->find($id);
        if (!$pedido) { $this->redirect(''); }
        return $pedido;
    }

    // Valida y guarda la captura. Devuelve [nombreArchivo|null, mensajeError|null]
    private function guardarComprobante($f) {
        if ($f['error'] !== UPLOAD_ERR_OK) {
            return [null, 'No se pudo subir la imagen. Prueba con otra o envía solo el número de operación.'];
        }
        if ($f['size'] > 3 * 1024 * 1024) {
            return [null, 'La imagen pesa más de 3 MB.'];
        }
        $info = @getimagesize($f['tmp_name']);
        $tipos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if (!$info || !isset($tipos[$info[2]])) {
            return [null, 'El comprobante debe ser una imagen JPG, PNG o WEBP.'];
        }
        $dir = PUBLIC_PATH . '/assets/img/comprobantes';
        if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
        $nombre = 'yape_' . bin2hex(random_bytes(8)) . '.' . $tipos[$info[2]];
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nombre)) {
            return [null, 'No se pudo guardar la imagen en el servidor.'];
        }
        return [$nombre, null];
    }

    // Solo se muestra el pedido que el visitante acaba de hacer
    public function gracias($id = 0) {
        $id = (int) $id;
        if (($_SESSION['ultimo_pedido'] ?? 0) !== $id) {
            $this->redirect('');
        }
        $modelo = $this->model('Pedido');
        $pedido = $modelo->find($id);
        if (!$pedido) { $this->redirect(''); }

        $this->view('tienda/gracias', [
            'titulo'  => 'Pedido recibido',
            'pedido'  => $pedido,
            'detalle' => $modelo->detalle($id),
        ]);
    }

    private function formulario($lineas, $total, $datos, $errores) {
        $this->view('tienda/checkout', [
            'titulo'  => 'Finalizar pedido',
            'lineas'  => $lineas,
            'total'   => $total,
            'd'       => $datos,
            'errores' => $errores,
            'metodos' => $this->model('MetodoPago')->activos(),
            'csrf'    => $this->csrfToken(),
        ]);
    }
}
