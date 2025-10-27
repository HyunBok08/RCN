<?php
class Database {
    private $host = "127.0.0.1"; 
    private $db_name = "proyecto_db"; 
    private $username = "root";
    private $password = ""; // si tu MySQL tiene contraseña, escríbela aquí
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch(PDOException $e) {
            echo "❌ Error de conexión: " . $e->getMessage();
            exit;
        }
        return $this->conn;
    }
}
