<?php
class Cliente extends Model {
    protected $table = 'clientes';

    public function all() {
        return $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM ventas v WHERE v.cliente_id = c.id AND v.estado = 'completada') AS total_ventas
             FROM clientes c ORDER BY c.id DESC")->fetchAll();
    }

    // ---- Búsqueda y paginación del listado ----
    private function filtro($q) {
        if ($q === '') { return ['', []]; }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return [' WHERE (c.nombre LIKE ? OR c.documento LIKE ? OR c.telefono LIKE ? OR c.email LIKE ?)', [$like, $like, $like, $like]];
    }

    public function contar($q = '') {
        list($where, $params) = $this->filtro($q);
        $st = $this->db->prepare("SELECT COUNT(*) FROM clientes c" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($q, $limite, $offset) {
        list($where, $params) = $this->filtro($q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT c.*, (SELECT COUNT(*) FROM ventas v WHERE v.cliente_id = c.id AND v.estado = 'completada') AS total_ventas
             FROM clientes c" . $where . " ORDER BY c.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT * FROM clientes WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create($d) {
        $st = $this->db->prepare("INSERT INTO clientes (nombre, documento, telefono, email, direccion) VALUES (?, ?, ?, ?, ?)");
        $st->execute([$d['nombre'], $d['documento'], $d['telefono'], $d['email'], $d['direccion']]);
        return (int) $this->db->lastInsertId();
    }

    public function update($id, $d) {
        $st = $this->db->prepare("UPDATE clientes SET nombre = ?, documento = ?, telefono = ?, email = ?, direccion = ? WHERE id = ?");
        $st->execute([$d['nombre'], $d['documento'], $d['telefono'], $d['email'], $d['direccion'], $id]);
    }

    public function delete($id) {
        $st = $this->db->prepare("DELETE FROM clientes WHERE id = ?");
        $st->execute([$id]);
    }

    public function enUso($id) {
        $st = $this->db->prepare("SELECT (SELECT COUNT(*) FROM ventas WHERE cliente_id = ?) + (SELECT COUNT(*) FROM pedidos WHERE cliente_id = ?)");
        $st->execute([$id, $id]);
        return (int) $st->fetchColumn() > 0;
    }

    // Para la tienda online: si el cliente ya existe (por documento o correo) se reutiliza
    public function buscarOCrear($d) {
        if ($d['documento'] !== '') {
            $st = $this->db->prepare("SELECT id FROM clientes WHERE documento = ? LIMIT 1");
            $st->execute([$d['documento']]);
            $id = $st->fetchColumn();
            if ($id) { return (int) $id; }
        }
        if ($d['email'] !== '') {
            $st = $this->db->prepare("SELECT id FROM clientes WHERE email = ? LIMIT 1");
            $st->execute([$d['email']]);
            $id = $st->fetchColumn();
            if ($id) { return (int) $id; }
        }
        return $this->create($d);
    }
}
