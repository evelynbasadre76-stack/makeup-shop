<?php

class Pedido extends Model {
    protected $table = 'pedidos';

    public function all($estado = null) {
        $sql = "SELECT p.*, c.nombre AS cliente, c.telefono, m.nombre AS metodo
                FROM pedidos p
                JOIN clientes c ON c.id = p.cliente_id
                JOIN metodos_pago m ON m.id = p.metodo_pago_id";
        $params = [];
        if ($estado) {
            $sql .= " WHERE p.estado = ?";
            $params[] = $estado;
        }
        $st = $this->db->prepare($sql . " ORDER BY p.id DESC LIMIT 500");
        $st->execute($params);
        return $st->fetchAll();
    }

    // ---- Búsqueda y paginación de la lista de pedidos ----
    private function filtro($estado, $q) {
        $condiciones = [];
        $params = [];
        if ($estado) {
            $condiciones[] = 'p.estado = ?';
            $params[] = $estado;
        }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $condiciones[] = '(c.nombre LIKE ? OR c.telefono LIKE ? OR CAST(p.id AS CHAR) LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        $where = $condiciones ? ' WHERE ' . implode(' AND ', $condiciones) : '';
        return [$where, $params];
    }

    public function contar($estado = null, $q = '') {
        list($where, $params) = $this->filtro($estado, $q);
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM pedidos p
             JOIN clientes c ON c.id = p.cliente_id
             JOIN metodos_pago m ON m.id = p.metodo_pago_id" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($estado, $q, $limite, $offset) {
        list($where, $params) = $this->filtro($estado, $q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT p.*, c.nombre AS cliente, c.telefono, m.nombre AS metodo
             FROM pedidos p
             JOIN clientes c ON c.id = p.cliente_id
             JOIN metodos_pago m ON m.id = p.metodo_pago_id" . $where .
            " ORDER BY p.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    // [ 'pendiente' => 2, 'confirmado' => 1, ... ]
    public function contarPorEstado() {
        return $this->db->query("SELECT estado, COUNT(*) FROM pedidos GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function countPendientes() {
        return (int) $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'")->fetchColumn();
    }

    public function pendientes($limite = 5) {
        $limite = (int) $limite;
        return $this->db->query(
            "SELECT p.*, c.nombre AS cliente, m.nombre AS metodo
             FROM pedidos p
             JOIN clientes c ON c.id = p.cliente_id
             JOIN metodos_pago m ON m.id = p.metodo_pago_id
             WHERE p.estado = 'pendiente'
             ORDER BY p.id DESC LIMIT $limite")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare(
            "SELECT p.*, c.nombre AS cliente, c.documento, c.telefono, c.email, m.nombre AS metodo, m.descripcion AS metodo_desc,
                    (SELECT v.id FROM ventas v WHERE v.pedido_id = p.id ORDER BY v.id DESC LIMIT 1) AS venta_id
             FROM pedidos p
             JOIN clientes c ON c.id = p.cliente_id
             JOIN metodos_pago m ON m.id = p.metodo_pago_id
             WHERE p.id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function detalle($pedidoId) {
        $st = $this->db->prepare(
            "SELECT d.*, p.nombre
             FROM detalle_pedidos d JOIN productos p ON p.id = d.producto_id
             WHERE d.pedido_id = ?");
        $st->execute([$pedidoId]);
        return $st->fetchAll();
    }

    // Crea el pedido de la tienda online. El stock NO se descuenta todavía:
    // se descuenta cuando el administrador confirma el pedido (se convierte en venta).
    public function crear($clienteId, $metodoPagoId, $direccion, $notas, $items, $pagoEstado = 'no_aplica') {
        if (!$items) { throw new Exception('El carrito está vacío.'); }

        $st = $this->db->prepare("SELECT id FROM metodos_pago WHERE id = ? AND estado = 1");
        $st->execute([(int) $metodoPagoId]);
        if (!$st->fetchColumn()) { throw new Exception('Elige un método de pago válido.'); }

        $this->db->beginTransaction();
        try {
            $total = 0;
            $lineas = [];
            $sel = $this->db->prepare("SELECT id, nombre, precio, stock, estado FROM productos WHERE id = ?");
            foreach ($items as $it) {
                $sel->execute([(int) $it['producto_id']]);
                $p = $sel->fetch();
                $cant = (int) $it['cantidad'];
                if (!$p || !$p['estado'] || $cant <= 0) {
                    throw new Exception('Uno de los productos ya no está disponible.');
                }
                if ((int) $p['stock'] < $cant) {
                    throw new Exception('Solo quedan ' . (int) $p['stock'] . ' unidades de "' . $p['nombre'] . '".');
                }
                $subtotal = round($p['precio'] * $cant, 2);
                $total += $subtotal;
                $lineas[] = [(int) $p['id'], $cant, $p['precio'], $subtotal];
            }

            $st = $this->db->prepare(
                "INSERT INTO pedidos (cliente_id, metodo_pago_id, direccion_entrega, notas, total, pago_estado) VALUES (?, ?, ?, ?, ?, ?)");
            $st->execute([$clienteId, (int) $metodoPagoId, $direccion, $notas, $total, $pagoEstado]);
            $pedidoId = (int) $this->db->lastInsertId();

            $ins = $this->db->prepare(
                "INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($lineas as $l) {
                $ins->execute([$pedidoId, $l[0], $l[1], $l[2], $l[3]]);
            }
            $this->db->commit();
            return $pedidoId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Confirma el pedido: crea la venta, descuenta el stock y marca el pedido como confirmado
    public function confirmar($pedidoId, $usuarioId) {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare("SELECT * FROM pedidos WHERE id = ? FOR UPDATE");
            $st->execute([$pedidoId]);
            $p = $st->fetch();
            if (!$p) { throw new Exception('El pedido no existe.'); }
            if ($p['estado'] !== 'pendiente') { throw new Exception('Solo se pueden confirmar pedidos pendientes.'); }
            if (in_array($p['pago_estado'], ['pendiente', 'por_verificar', 'rechazado'], true)) {
                throw new Exception('Primero verifica el pago con Yape de este pedido.');
            }

            $items = [];
            foreach ($this->detalle($pedidoId) as $d) {
                $items[] = ['producto_id' => $d['producto_id'], 'cantidad' => $d['cantidad']];
            }

            $venta = new Venta();
            $ventaId = $venta->registrar($p['cliente_id'], $usuarioId, $items, $p['metodo_pago_id'], $pedidoId);

            $this->db->prepare("UPDATE pedidos SET estado = 'confirmado' WHERE id = ?")->execute([$pedidoId]);
            $this->db->commit();
            return $ventaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Cambia el estado solo si el pedido estaba en el estado esperado
    public function cambiarEstado($id, $desde, $hacia) {
        $st = $this->db->prepare("UPDATE pedidos SET estado = ? WHERE id = ? AND estado = ?");
        $st->execute([$hacia, $id, $desde]);
        return $st->rowCount() > 0;
    }

    // ---------- Pago con Yape ----------

    // El cliente informa su pago: código de operación y (opcional) captura del comprobante
    public function registrarPagoYape($id, $referencia, $comprobante) {
        $st = $this->db->prepare(
            "UPDATE pedidos SET pago_estado = 'por_verificar', pago_referencia = ?,
                    pago_comprobante = COALESCE(?, pago_comprobante)
             WHERE id = ? AND estado = 'pendiente' AND pago_estado IN ('pendiente', 'rechazado', 'por_verificar')");
        $st->execute([$referencia, $comprobante, $id]);
        return $st->rowCount() > 0;
    }

    // El administrador revisa su app de Yape y marca el pago como recibido o rechazado
    public function cambiarPago($id, $nuevo) {
        $st = $this->db->prepare(
            "UPDATE pedidos SET pago_estado = ?
             WHERE id = ? AND estado = 'pendiente' AND pago_estado IN ('pendiente', 'por_verificar', 'rechazado')");
        $st->execute([$nuevo, $id]);
        return $st->rowCount() > 0;
    }
}
