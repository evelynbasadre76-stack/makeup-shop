<?php
class Proveedor extends Model {
    protected $table = 'proveedores';

    public function all() {
        return $this->db->query(
            "SELECT pr.*, (SELECT COUNT(*) FROM productos p WHERE p.proveedor_id = pr.id) AS total_productos
             FROM proveedores pr ORDER BY pr.id DESC")->fetchAll();
    }

    // ---- Búsqueda y paginación del listado ----
    private function filtro($q) {
        if ($q === '') { return ['', []]; }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return [' WHERE (pr.nombre LIKE ? OR pr.ruc LIKE ? OR pr.telefono LIKE ? OR pr.email LIKE ?)', [$like, $like, $like, $like]];
    }

    public function contar($q = '') {
        list($where, $params) = $this->filtro($q);
        $st = $this->db->prepare("SELECT COUNT(*) FROM proveedores pr" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($q, $limite, $offset) {
        list($where, $params) = $this->filtro($q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT pr.*, (SELECT COUNT(*) FROM productos p WHERE p.proveedor_id = pr.id) AS total_productos
             FROM proveedores pr" . $where . " ORDER BY pr.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function activos() {
        return $this->db->query("SELECT * FROM proveedores WHERE estado = 1 ORDER BY nombre")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT * FROM proveedores WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create($d) {
        $st = $this->db->prepare("INSERT INTO proveedores (nombre, ruc, telefono, email, direccion, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $st->execute([$d['nombre'], $d['ruc'], $d['telefono'], $d['email'], $d['direccion'], $d['estado']]);
    }

    public function update($id, $d) {
        $st = $this->db->prepare("UPDATE proveedores SET nombre = ?, ruc = ?, telefono = ?, email = ?, direccion = ?, estado = ? WHERE id = ?");
        $st->execute([$d['nombre'], $d['ruc'], $d['telefono'], $d['email'], $d['direccion'], $d['estado'], $id]);
    }

    public function delete($id) {
        $st = $this->db->prepare("DELETE FROM proveedores WHERE id = ?");
        $st->execute([$id]);
    }

    public function enUso($id) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE proveedor_id = ?");
        $st->execute([$id]);
        return (int) $st->fetchColumn() > 0;
    }
}
