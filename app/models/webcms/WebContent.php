<?php
require_once '../app/core/Database.php';

class WebContent {
    private $conn;
    private $table_name = "web_content";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todo el contenido agrupado por sección
    public function getAllGroupedBySection() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY seccion, id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[$row['seccion']][$row['clave']] = [
                'valor' => $row['valor'],
                'descripcion' => $row['descripcion']
            ];
        }
        return $result;
    }

    // Obtener todo el contenido como clave => valor plano (para la web pública)
    public function getPlano() {
        $query = "SELECT clave, valor FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[$row['clave']] = $row['valor'];
        }
        return $result;
    }

    // Actualizar múltiple contenido a la vez
    public function updateBatch($data) {
        $query = "UPDATE " . $this->table_name . " SET valor = :valor WHERE clave = :clave";
        $stmt = $this->conn->prepare($query);
        
        $success = true;
        $this->conn->beginTransaction();
        try {
            foreach ($data as $clave => $valor) {
                // Sanitizar y limpiar el valor antes de guardar
                $valorClean = trim($valor);
                $stmt->bindParam(':valor', $valorClean);
                $stmt->bindParam(':clave', $clave);
                $stmt->execute();
            }
            $this->conn->commit();
        } catch (PDOException $e) {
            $this->conn->rollBack();
            $success = false;
        }
        return $success;
    }
}
?>
