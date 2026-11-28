<?php
class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::conn();
    }

    public function count() {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
