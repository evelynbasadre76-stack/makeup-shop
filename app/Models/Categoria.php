<?php
class Categoria extends Model {
    protected $table = 'categorias';

    public function all() {
        return $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS total_productos
             FROM categorias c ORDER BY c.id DESC")->fetchAll();
    }

    // ---- Búsqueda y paginación del listado ----
    private function filtro($q) {
        if ($q === '') { return ['', []]; }
        return [' WHERE c.nombre LIKE ?', ['%' . addcslashes($q, '%_\\') . '%']];
    }

    public function contar($q = '') {
        list($where, $params) = $this->filtro($q);
        $st = $this->db->prepare("SELECT COUNT(*) FROM categorias c" . $where);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public function buscar($q, $limite, $offset) {
        list($where, $params) = $this->filtro($q);
        $limite = (int) $limite;
        $offset = (int) $offset;
        $st = $this->db->prepare(
            "SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS total_productos
             FROM categorias c" . $where . " ORDER BY c.id DESC LIMIT $limite OFFSET $offset");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function activas() {
        return $this->db->query("SELECT * FROM categorias WHERE estado = 1 ORDER BY nombre")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT * FROM categorias WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create($d) {
        $st = $this->db->prepare("INSERT INTO categorias (nombre, estado) VALUES (?, ?)");
        $st->execute([$d['nombre'], $d['estado']]);
    }

    public function update($id, $d) {
        $st = $this->db->prepare("UPDATE categorias SET nombre = ?, estado = ? WHERE id = ?");
        $st->execute([$d['nombre'], $d['estado'], $id]);
    }

    public function delete($id) {
        $st = $this->db->prepare("DELETE FROM categorias WHERE id = ?");
        $st->execute([$id]);
    }

    public function enUso($id) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
        $st->execute([$id]);
        return (int) $st->fetchColumn() > 0;
    }
}
