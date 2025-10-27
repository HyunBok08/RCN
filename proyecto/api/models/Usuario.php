<?php
// api/models/Usuario.php
class Usuario {
    private $conn;
    private $table = "usuarios";

    public $id;
    public $nombre;
    public $correo;
    public $password;
    public $rol;
    public $telefono;
    public $direccion;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function existsByEmail() {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE correo = ? LIMIT 1");
        $stmt->execute([$this->correo]);
        return $stmt->fetch() ? true : false;
    }

    public function create() {
        $query = "INSERT INTO {$this->table} (nombre, correo, password, rol, telefono, direccion) VALUES (:nombre, :correo, :password, :rol, :telefono, :direccion)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre' => $this->nombre,
            ':correo' => $this->correo,
            ':password' => $this->password,
            ':rol' => $this->rol,
            ':telefono' => $this->telefono,
            ':direccion' => $this->direccion
        ]);
    }

    public function findByEmail() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE correo = ? LIMIT 1");
        $stmt->execute([$this->correo]);
        return $stmt->fetch();
    }
}
