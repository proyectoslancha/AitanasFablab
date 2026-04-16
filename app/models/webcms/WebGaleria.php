<?php
require_once '../app/core/Database.php';

class WebGaleria {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM web_galeria ORDER BY orden ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getActivas() {
        $sql = "SELECT * FROM web_galeria WHERE activo = 1 ORDER BY orden ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM web_galeria WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($titulo, $imagen_url) {
        // Find last order
        $sqlMax = "SELECT MAX(orden) as max_ord FROM web_galeria";
        $stmtMax = $this->conn->query($sqlMax);
        $max = $stmtMax->fetch(PDO::FETCH_ASSOC)['max_ord'];
        $orden = ($max !== null) ? $max + 1 : 1;

        $sql = "INSERT INTO web_galeria (titulo, imagen_url, orden, activo) VALUES (?, ?, ?, 1)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$titulo, $imagen_url, $orden]);
    }

    public function update($id, $titulo) {
        $sql = "UPDATE web_galeria SET titulo = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$titulo, $id]);
    }

    public function updateEstado($id, $activo) {
        $sql = "UPDATE web_galeria SET activo = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$activo, $id]);
    }
    
    public function updateOrden($id, $orden) {
        $sql = "UPDATE web_galeria SET orden = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$orden, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM web_galeria WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
