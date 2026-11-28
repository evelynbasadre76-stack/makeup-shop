<?php
class Venta extends Model {
    protected $table = 'ventas';

    public function all() {
        return $this->db->query(
            "SELECT v.*, COALESCE(c.nombre, 'Público general') AS cliente, u.nombre AS vendedor, m.nombre AS metodo
             FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN usuarios u ON u.id = v.usuario_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id
             ORDER BY v.id DESC LIMIT 500")->fetchAll();
    }

    // ---- Búsqueda y paginación del historial ----
    private function filtro($q) {
        if ($q === '') { return ['', []]; }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return [" WHERE (CAST(v.id AS CHAR) LIKE ? OR COALESCE(c.nombre, 'Público general') LIKE ? OR u.nombre LIKE ? OR m.nombre LIKE ?)",
                [$like, $like, $like, $like]];
    }

    public function contar($q = '') {
        list($where, $params) = $this->filtro($q);
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN usuarios u ON u.id = v.usuario_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($q, $limite, $offset) {
        list($where, $params) = $this->filtro($q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT v.*, COALESCE(c.nombre, 'Público general') AS cliente, u.nombre AS vendedor, m.nombre AS metodo
             FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN usuarios u ON u.id = v.usuario_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id" . $where .
            " ORDER BY v.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function recientes($limite = 5) {
        $limite = (int) $limite;
        return $this->db->query(
            "SELECT v.*, COALESCE(c.nombre, 'Público general') AS cliente, m.nombre AS metodo
             FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id
             ORDER BY v.id DESC LIMIT $limite")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare(
            "SELECT v.*, COALESCE(c.nombre, 'Público general') AS cliente, u.nombre AS vendedor, m.nombre AS metodo
             FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN usuarios u ON u.id = v.usuario_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id
             WHERE v.id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function detalle($ventaId) {
        $st = $this->db->prepare(
            "SELECT d.*, p.nombre
             FROM detalle_ventas d
             JOIN productos p ON p.id = d.producto_id
             WHERE d.venta_id = ?");
        $st->execute([$ventaId]);
        return $st->fetchAll();
    }

    // Las ventas anuladas no cuentan en los totales
    public function totalVendido() {
        return (float) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM ventas WHERE estado = 'completada'")->fetchColumn();
    }

    public function countHoy() {
        return (int) $this->db->query("SELECT COUNT(*) FROM ventas WHERE estado = 'completada' AND DATE(fecha) = CURDATE()")->fetchColumn();
    }

    public function totalHoy() {
        return (float) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM ventas WHERE estado = 'completada' AND DATE(fecha) = CURDATE()")->fetchColumn();
    }

    // Registra una venta completa en su propia transacción
    public function crear($clienteId, $usuarioId, $items, $metodoPagoId, $pedidoId = null) {
        $this->db->beginTransaction();
        try {
            $id = $this->registrar($clienteId, $usuarioId, $items, $metodoPagoId, $pedidoId);
            $this->db->commit();
            return $id;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Hace el trabajo de registrar la venta. REQUIERE una transacción abierta
    // (la abre crear() o Pedido::confirmar()). Los precios salen de la base de datos.
    public function registrar($clienteId, $usuarioId, $items, $metodoPagoId, $pedidoId = null) {
        if (!$items) {
            throw new Exception('Agrega al menos un producto a la venta.');
        }

        $st = $this->db->prepare("SELECT id FROM metodos_pago WHERE id = ? AND estado = 1");
        $st->execute([(int) $metodoPagoId]);
        if (!$st->fetchColumn()) {
            throw new Exception('Elige un método de pago válido.');
        }

        // Une productos repetidos y valida los datos
        $agrupados = [];
        foreach ($items as $it) {
            $pid  = (int) $it['producto_id'];
            $cant = (int) $it['cantidad'];
            if ($pid <= 0 || $cant <= 0) {
                throw new Exception('Hay datos de producto no válidos.');
            }
            $agrupados[$pid] = ($agrupados[$pid] ?? 0) + $cant;
        }
        ksort($agrupados);

        $total  = 0;
        $lineas = [];
        $sel = $this->db->prepare("SELECT id, nombre, precio, stock, estado FROM productos WHERE id = ? FOR UPDATE");
        foreach ($agrupados as $pid => $cant) {
            $sel->execute([$pid]);
            $p = $sel->fetch();
            if (!$p || !$p['estado']) {
                throw new Exception('Uno de los productos ya no está disponible.');
            }
            if ((int) $p['stock'] < $cant) {
                throw new Exception('Stock insuficiente de "' . $p['nombre'] . '" (disponible: ' . (int) $p['stock'] . ').');
            }
            $subtotal = round($p['precio'] * $cant, 2);
            $total   += $subtotal;
            $lineas[] = [$pid, $cant, $p['precio'], $subtotal, (int) $p['stock'] - $cant];
        }

        $st = $this->db->prepare(
            "INSERT INTO ventas (cliente_id, usuario_id, metodo_pago_id, pedido_id, total) VALUES (?, ?, ?, ?, ?)");
        $st->execute([$clienteId ?: null, $usuarioId, (int) $metodoPagoId, $pedidoId, $total]);
        $ventaId = (int) $this->db->lastInsertId();

        $ins = $this->db->prepare(
            "INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
        $upd = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $mov = $this->db->prepare(
            "INSERT INTO movimientos_stock (producto_id, usuario_id, tipo, cantidad, motivo, referencia, referencia_id, stock_resultante)
             VALUES (?, ?, 'salida', ?, ?, 'venta', ?, ?)");
        $motivo = 'Venta N° ' . str_pad($ventaId, 5, '0', STR_PAD_LEFT);

        foreach ($lineas as $l) {
            $ins->execute([$ventaId, $l[0], $l[1], $l[2], $l[3]]);
            $upd->execute([$l[1], $l[0]]);
            $mov->execute([$l[0], $usuarioId, $l[1], $motivo, $ventaId, $l[4]]);
        }
        return $ventaId;
    }

    // Anula una venta: devuelve el stock y deja el movimiento en el kardex
    public function anular($ventaId, $usuarioId) {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare("SELECT * FROM ventas WHERE id = ? FOR UPDATE");
            $st->execute([$ventaId]);
            $v = $st->fetch();
            if (!$v) { throw new Exception('La venta no existe.'); }
            if ($v['estado'] !== 'completada') { throw new Exception('Esa venta ya estaba anulada.'); }

            $motivo = 'Anulación de venta N° ' . str_pad($ventaId, 5, '0', STR_PAD_LEFT);
            $selStock = $this->db->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
            $upd = $this->db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $mov = $this->db->prepare(
                "INSERT INTO movimientos_stock (producto_id, usuario_id, tipo, cantidad, motivo, referencia, referencia_id, stock_resultante)
                 VALUES (?, ?, 'entrada', ?, ?, 'venta', ?, ?)");

            foreach ($this->detalle($ventaId) as $d) {
                $selStock->execute([$d['producto_id']]);
                $stockActual = (int) $selStock->fetchColumn();
                $upd->execute([$d['cantidad'], $d['producto_id']]);
                $mov->execute([$d['producto_id'], $usuarioId, $d['cantidad'], $motivo, $ventaId, $stockActual + (int) $d['cantidad']]);
            }

            $this->db->prepare("UPDATE ventas SET estado = 'anulada' WHERE id = ?")->execute([$ventaId]);
            if ($v['pedido_id']) {
                $this->db->prepare("UPDATE pedidos SET estado = 'cancelado' WHERE id = ?")->execute([$v['pedido_id']]);
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
