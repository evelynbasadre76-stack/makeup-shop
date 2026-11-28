<?php
class Bitacora extends Model {
    protected $table = 'bitacora';

    public function registrar($usuarioId, $accion, $detalle = '') {
        $st = $this->db->prepare("INSERT INTO bitacora (usuario_id, accion, detalle, ip) VALUES (?, ?, ?, ?)");
        $st->execute([$usuarioId, substr($accion, 0, 50), substr($detalle, 0, 255), $_SERVER['REMOTE_ADDR'] ?? '']);
    }

    public function recientes($limite = 200) {
        $limite = (int) $limite;
        return $this->db->query(
            "SELECT b.*, COALESCE(u.nombre, 'Visitante / sistema') AS usuario
             FROM bitacora b LEFT JOIN usuarios u ON u.id = b.usuario_id
             ORDER BY b.id DESC LIMIT $limite")->fetchAll();
    }
}
