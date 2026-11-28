<?php
class MetodoPago extends Model {
    protected $table = 'metodos_pago';

    public function all() {
        return $this->db->query(
            "SELECT m.*, (SELECT COUNT(*) FROM ventas v WHERE v.metodo_pago_id = m.id) AS total_ventas
             FROM metodos_pago m ORDER BY m.id")->fetchAll();
    }

    public function activos() {
        return $this->db->query("SELECT * FROM metodos_pago WHERE estado = 1 ORDER BY id")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT * FROM metodos_pago WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create($d) {
        $st = $this->db->prepare("INSERT INTO metodos_pago (nombre, descripcion, estado) VALUES (?, ?, ?)");
        $st->execute([$d['nombre'], $d['descripcion'], $d['estado']]);
    }

    public function update($id, $d) {
        $st = $this->db->prepare("UPDATE metodos_pago SET nombre = ?, descripcion = ?, estado = ? WHERE id = ?");
        $st->execute([$d['nombre'], $d['descripcion'], $d['estado'], $id]);
    }

    // Un método se considera Yape si su nombre contiene "yape" (así funciona aunque lo renombres)
    public static function esYape($nombre) {
        return stripos((string) $nombre, 'yape') !== false;
    }

    public function esYapeId($id) {
        $m = $this->find((int) $id);
        return $m && self::esYape($m['nombre']);
    }
}
