<?php
class Reporte extends Model {
    // Rango de fechas: desde 00:00 del día "desde" hasta el final del día "hasta"
    private $rango = "v.estado = 'completada' AND v.fecha >= ? AND v.fecha < DATE_ADD(?, INTERVAL 1 DAY)";

    public function resumen($desde, $hasta) {
        $st = $this->db->prepare(
            "SELECT COUNT(*) AS n, COALESCE(SUM(v.total), 0) AS total, COALESCE(AVG(v.total), 0) AS promedio
             FROM ventas v WHERE {$this->rango}");
        $st->execute([$desde, $hasta]);
        return $st->fetch();
    }

    public function ventasPorDia($desde, $hasta) {
        $st = $this->db->prepare(
            "SELECT DATE(v.fecha) AS dia, COUNT(*) AS n, SUM(v.total) AS total
             FROM ventas v WHERE {$this->rango}
             GROUP BY DATE(v.fecha) ORDER BY dia");
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    public function porMetodoPago($desde, $hasta) {
        $st = $this->db->prepare(
            "SELECT m.nombre, COUNT(v.id) AS n, SUM(v.total) AS total
             FROM ventas v JOIN metodos_pago m ON m.id = v.metodo_pago_id
             WHERE {$this->rango}
             GROUP BY m.id, m.nombre ORDER BY total DESC");
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    public function listadoVentas($desde, $hasta) {
        $st = $this->db->prepare(
            "SELECT v.id, v.fecha, v.total, COALESCE(c.nombre, 'Público general') AS cliente, m.nombre AS metodo
             FROM ventas v
             LEFT JOIN clientes c ON c.id = v.cliente_id
             JOIN metodos_pago m ON m.id = v.metodo_pago_id
             WHERE {$this->rango}
             ORDER BY v.fecha DESC");
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    public function masVendidos($desde, $hasta, $limite = 10) {
        $limite = (int) $limite;
        $st = $this->db->prepare(
            "SELECT p.id, p.nombre, p.marca, c.nombre AS categoria,
                    SUM(d.cantidad) AS unidades, SUM(d.subtotal) AS ingresos
             FROM detalle_ventas d
             JOIN ventas v ON v.id = d.venta_id
             JOIN productos p ON p.id = d.producto_id
             JOIN categorias c ON c.id = p.categoria_id
             WHERE {$this->rango}
             GROUP BY p.id, p.nombre, p.marca, c.nombre
             ORDER BY unidades DESC, ingresos DESC
             LIMIT $limite");
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    public function mejoresClientes($desde, $hasta, $limite = 10) {
        $limite = (int) $limite;
        $st = $this->db->prepare(
            "SELECT cl.id, cl.nombre, cl.documento, cl.telefono,
                    COUNT(v.id) AS compras, SUM(v.total) AS gastado, MAX(v.fecha) AS ultima
             FROM ventas v JOIN clientes cl ON cl.id = v.cliente_id
             WHERE {$this->rango}
             GROUP BY cl.id, cl.nombre, cl.documento, cl.telefono
             ORDER BY gastado DESC
             LIMIT $limite");
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    // Kardex: últimos movimientos de inventario (opcionalmente de un solo producto)
    public function kardex($productoId = 0, $limite = 300) {
        $limite = (int) $limite;
        $sql = "SELECT mv.*, p.nombre AS producto, COALESCE(u.nombre, 'Sistema') AS usuario
                FROM movimientos_stock mv
                JOIN productos p ON p.id = mv.producto_id
                LEFT JOIN usuarios u ON u.id = mv.usuario_id";
        $params = [];
        if ($productoId > 0) {
            $sql .= " WHERE mv.producto_id = ?";
            $params[] = (int) $productoId;
        }
        $st = $this->db->prepare($sql . " ORDER BY mv.id DESC LIMIT $limite");
        $st->execute($params);
        return $st->fetchAll();
    }

    // Para el dashboard: el producto y el cliente número 1 de todos los tiempos
    public function productoEstrella() {
        $fila = $this->masVendidos('2000-01-01', '2999-12-31', 1);
        return $fila ? $fila[0] : null;
    }

    public function mejorCliente() {
        $fila = $this->mejoresClientes('2000-01-01', '2999-12-31', 1);
        return $fila ? $fila[0] : null;
    }
}
