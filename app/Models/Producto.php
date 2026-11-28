<?php
class Producto extends Model {
    protected $table = 'productos';

    public function all() {
        $sql = "SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
                FROM productos p
                JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN proveedores pr ON pr.id = p.proveedor_id
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // ---- Búsqueda y paginación del listado ----
    private function filtro($q) {
        if ($q === '') { return ['', []]; }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return [' WHERE (p.nombre LIKE ? OR p.marca LIKE ? OR c.nombre LIKE ?)', [$like, $like, $like]];
    }

    public function contar($q = '') {
        list($where, $params) = $this->filtro($q);
        $st = $this->db->prepare("SELECT COUNT(*) FROM productos p JOIN categorias c ON c.id = p.categoria_id" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($q, $limite, $offset) {
        list($where, $params) = $this->filtro($q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
             FROM productos p
             JOIN categorias c ON c.id = p.categoria_id
             LEFT JOIN proveedores pr ON pr.id = p.proveedor_id" . $where .
            " ORDER BY p.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT * FROM productos WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    // Devuelve los productos ACTIVOS de la lista de ids, indexados por id (para el carrito)
    public function porIds($ids) {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) { return []; }
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria
             FROM productos p JOIN categorias c ON c.id = p.categoria_id
             WHERE p.estado = 1 AND p.id IN ($marcas)");
        $st->execute($ids);
        $res = [];
        foreach ($st->fetchAll() as $fila) { $res[(int) $fila['id']] = $fila; }
        return $res;
    }

    public function create($d, $usuarioId = null) {
        $st = $this->db->prepare(
            "INSERT INTO productos (categoria_id, proveedor_id, nombre, marca, descripcion, precio, stock, imagen, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $st->execute([$d['categoria_id'], $d['proveedor_id'] ?: null, $d['nombre'], $d['marca'], $d['descripcion'],
                      $d['precio'], $d['stock'], $d['imagen'], $d['estado']]);
        $id = (int) $this->db->lastInsertId();
        if ((int) $d['stock'] > 0) {
            $this->registrarMovimiento($id, $usuarioId, 'entrada', (int) $d['stock'], 'Stock inicial', 'producto', $id, (int) $d['stock']);
        }
        return $id;
    }

    public function update($id, $d, $usuarioId = null) {
        $antes = $this->find($id);
        $st = $this->db->prepare(
            "UPDATE productos SET categoria_id = ?, proveedor_id = ?, nombre = ?, marca = ?, descripcion = ?,
                    precio = ?, stock = ?, imagen = ?, estado = ?
             WHERE id = ?");
        $st->execute([$d['categoria_id'], $d['proveedor_id'] ?: null, $d['nombre'], $d['marca'], $d['descripcion'],
                      $d['precio'], $d['stock'], $d['imagen'], $d['estado'], $id]);

        // Si cambió el stock al editar, queda registrado en el kardex
        $dif = (int) $d['stock'] - (int) $antes['stock'];
        if ($dif !== 0) {
            $this->registrarMovimiento($id, $usuarioId, $dif > 0 ? 'entrada' : 'salida', abs($dif),
                                       'Ajuste al editar el producto', 'ajuste', $id, (int) $d['stock']);
        }
    }

    public function delete($id) {
        // Todo o nada: si el producto tiene ventas o pedidos, falla y NO se pierde su kardex
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM movimientos_stock WHERE producto_id = ?")->execute([$id]);
            $this->db->prepare("DELETE FROM productos WHERE id = ?")->execute([$id]);
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function desactivar($id) {
        $st = $this->db->prepare("UPDATE productos SET estado = 0 WHERE id = ?");
        $st->execute([$id]);
    }

    // Entrada o salida manual de inventario (reposición, merma, ajuste)
    public function moverStock($id, $tipo, $cantidad, $motivo, $usuarioId) {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
            $st->execute([$id]);
            $stock = $st->fetchColumn();
            if ($stock === false) { throw new Exception('El producto no existe.'); }

            $nuevo = $tipo === 'entrada' ? (int) $stock + $cantidad : (int) $stock - $cantidad;
            if ($nuevo < 0) {
                throw new Exception('No puedes sacar ' . $cantidad . ' unidades: solo hay ' . (int) $stock . ' en stock.');
            }
            $this->db->prepare("UPDATE productos SET stock = ? WHERE id = ?")->execute([$nuevo, $id]);
            $this->registrarMovimiento($id, $usuarioId, $tipo, $cantidad, $motivo, 'ajuste', $id, $nuevo);
            $this->db->commit();
            return $nuevo;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function registrarMovimiento($productoId, $usuarioId, $tipo, $cantidad, $motivo, $referencia, $referenciaId, $stockResultante) {
        $st = $this->db->prepare(
            "INSERT INTO movimientos_stock (producto_id, usuario_id, tipo, cantidad, motivo, referencia, referencia_id, stock_resultante)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $st->execute([$productoId, $usuarioId, $tipo, $cantidad, $motivo, $referencia, $referenciaId, $stockResultante]);
    }

    // Solo productos activos y con stock, para la tienda pública
    public function catalogo() {
        $sql = "SELECT p.*, c.nombre AS categoria
                FROM productos p
                JOIN categorias c ON c.id = p.categoria_id
                WHERE p.estado = 1 AND p.stock > 0
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function stockBajo($limite = 10) {
        $st = $this->db->prepare("SELECT * FROM productos WHERE stock < ? AND estado = 1 ORDER BY stock ASC LIMIT 5");
        $st->execute([$limite]);
        return $st->fetchAll();
    }

    public function countStockBajo($limite = 10) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE stock < ? AND estado = 1");
        $st->execute([$limite]);
        return (int) $st->fetchColumn();
    }
}
