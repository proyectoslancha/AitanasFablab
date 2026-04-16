<?php
require_once '../app/core/Database.php';

class WebProyecto {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT id, titulo, slug, cliente, fecha_proyecto, estado, created_at FROM web_proyectos ORDER BY fecha_proyecto DESC, created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPublicados() {
        $sql = "SELECT * FROM web_proyectos WHERE estado = 'publicado' ORDER BY fecha_proyecto DESC, created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM web_proyectos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM web_proyectos WHERE slug = ? AND estado = 'publicado'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos) {
        $sql = "INSERT INTO web_proyectos (titulo, slug, cliente, descripcion_corta, contenido, imagen_principal, fecha_proyecto, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $datos['titulo'],
            $datos['slug'],
            $datos['cliente'],
            $datos['descripcion_corta'],
            $datos['contenido'],
            $datos['imagen_principal'],
            $datos['fecha_proyecto'] ?: null,
            $datos['estado']
        ]);
    }

    public function update($id, $datos) {
        $sql = "UPDATE web_proyectos SET 
                titulo = ?, slug = ?, cliente = ?, descripcion_corta = ?, contenido = ?, fecha_proyecto = ?, estado = ?";
                
        $params = [
            $datos['titulo'], $datos['slug'], $datos['cliente'], $datos['descripcion_corta'], 
            $datos['contenido'], $datos['fecha_proyecto'] ?: null, $datos['estado']
        ];
        
        if (!empty($datos['imagen_principal'])) {
            $sql .= ", imagen_principal = ?";
            $params[] = $datos['imagen_principal'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function updateEstado($id, $estado) {
        $sql = "UPDATE web_proyectos SET estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM web_proyectos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
