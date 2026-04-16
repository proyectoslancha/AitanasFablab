<?php
require_once '../app/core/Database.php';

class WebServicio {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM web_servicios ORDER BY orden ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getActivos() {
        $sql = "SELECT * FROM web_servicios WHERE activo = 1 ORDER BY orden ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM web_servicios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos) {
        $sqlMax = "SELECT MAX(orden) as max_ord FROM web_servicios";
        $stmtMax = $this->conn->query($sqlMax);
        $max = $stmtMax->fetch(PDO::FETCH_ASSOC)['max_ord'];
        $orden = ($max !== null) ? $max + 1 : 1;

        $sql = "INSERT INTO web_servicios (titulo, descripcion_corta, descripcion_larga, icono, imagen, precio_desde, whatsapp_msg, enlace, orden, activo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $datos['titulo'],
            $datos['descripcion_corta'],
            $datos['descripcion_larga'] ?? '',
            $datos['icono'] ?? 'bi-box',
            $datos['imagen'] ?? '',
            $datos['precio_desde'] ?: null,
            $datos['whatsapp_msg'] ?? '',
            $datos['enlace'] ?? '',
            $orden
        ]);
    }

    public function update($id, $datos) {
        // Build dynamic SET to avoid overwriting imagen if not changed
        $sets  = "titulo=?, descripcion_corta=?, descripcion_larga=?, icono=?, precio_desde=?, whatsapp_msg=?, enlace=?";
        $vals  = [
            $datos['titulo'],
            $datos['descripcion_corta'],
            $datos['descripcion_larga'] ?? '',
            $datos['icono'],
            $datos['precio_desde'] ?: null,
            $datos['whatsapp_msg'] ?? '',
            $datos['enlace'] ?? '',
        ];
        if (!empty($datos['imagen'])) {
            $sets .= ', imagen=?';
            $vals[] = $datos['imagen'];
        }
        $vals[] = $id;
        $sql = "UPDATE web_servicios SET {$sets} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($vals);
    }

    public function updateEstado($id, $activo) {
        $sql = "UPDATE web_servicios SET activo = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$activo, $id]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM web_servicios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
