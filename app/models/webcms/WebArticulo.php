<?php
require_once '../app/core/Database.php';

class WebArticulo {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT id, titulo, slug, estado, visitas, created_at, updated_at FROM web_articulos ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPublicados() {
        $sql = "SELECT * FROM web_articulos WHERE estado = 'publicado' ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM web_articulos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM web_articulos WHERE slug = ? AND estado = 'publicado'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos) {
        $sql = "INSERT INTO web_articulos (titulo, slug, resumen, contenido, imagen_portada, estado) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $datos['titulo'],
            $datos['slug'],
            $datos['resumen'],
            $datos['contenido'],
            $datos['imagen_portada'],
            $datos['estado']
        ]);
    }

    public function update($id, $datos) {
        $sql = "UPDATE web_articulos SET 
                titulo = ?, slug = ?, resumen = ?, contenido = ?, estado = ?";
                
        $params = [
            $datos['titulo'], $datos['slug'], $datos['resumen'], 
            $datos['contenido'], $datos['estado']
        ];
        
        if (!empty($datos['imagen_portada'])) {
            $sql .= ", imagen_portada = ?";
            $params[] = $datos['imagen_portada'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function updateVisitas($id) {
        $sql = "UPDATE web_articulos SET visitas = visitas + 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function updateEstado($id, $estado) {
        $sql = "UPDATE web_articulos SET estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM web_articulos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
