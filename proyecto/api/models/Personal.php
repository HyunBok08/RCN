<?php
// api/models/Personal.php
class Personal {
    private $conn;
    private $table = "personales";

    public $id;
    public $titulo;
    public $descripcion;
    public $creado_por;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (titulo, descripcion, creado_por) VALUES (?, ?, ?)");
        return $stmt->execute([$this->titulo, $this->descripcion, $this->creado_por]);
    }

    public function update() {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET titulo = ?, descripcion = ? WHERE id = ?");
        return $stmt->execute([$this->titulo, $this->descripcion, $this->id]);
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$this->id]);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT p.*, u.nombre as creador FROM {$this->table} p LEFT JOIN usuarios u ON p.creado_por = u.id WHERE p.id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function listAll() {
        $stmt = $this->conn->query("SELECT p.*, u.nombre as creador FROM {$this->table} p LEFT JOIN usuarios u ON p.creado_por = u.id ORDER BY p.id DESC");
        return $stmt->fetchAll();
    }

    public function listByUser($userId) {
        $stmt = $this->conn->prepare("SELECT p.*, u.nombre as creador FROM {$this->table} p LEFT JOIN usuarios u ON p.creado_por = u.id WHERE p.creado_por = ? ORDER BY p.id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
