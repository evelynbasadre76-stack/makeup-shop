<?php
class Usuario extends Model {
    protected $table = 'usuarios';

    public function findByEmail($email) {
        $st = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND estado = 1 LIMIT 1");
        $st->execute([$email]);
        return $st->fetch();
    }

    public function all() {
        return $this->db->query("SELECT id, nombre, email, rol, estado, creado_en FROM usuarios ORDER BY id")->fetchAll();
    }

    public function find($id) {
        $st = $this->db->prepare("SELECT id, nombre, email, rol, estado FROM usuarios WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function emailExiste($email, $excluirId = 0) {
        $st = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ? AND id <> ?");
        $st->execute([$email, $excluirId]);
        return (int) $st->fetchColumn() > 0;
    }

    public function create($d) {
        $st = $this->db->prepare("INSERT INTO usuarios (nombre, email, password, rol, estado) VALUES (?, ?, ?, ?, ?)");
        $st->execute([$d['nombre'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT), $d['rol'], $d['estado']]);
    }

    public function update($id, $d) {
        $st = $this->db->prepare("UPDATE usuarios SET nombre = ?, email = ?, rol = ?, estado = ? WHERE id = ?");
        $st->execute([$d['nombre'], $d['email'], $d['rol'], $d['estado'], $id]);
        if (!empty($d['password'])) {
            $st = $this->db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $st->execute([password_hash($d['password'], PASSWORD_DEFAULT), $id]);
        }
    }
}
