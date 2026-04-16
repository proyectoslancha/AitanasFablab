<?php
require_once '../app/core/Database.php';

class WebSlider {
    private $conn;
    private $table = 'web_slider';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY orden ASC, id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActivos() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY orden ASC, id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (titulo, descripcion, imagen_url, enlace, texto_boton, orden, activo) 
             VALUES (:titulo, :descripcion, :imagen_url, :enlace, :texto_boton, :orden, :activo)"
        );
        return $stmt->execute([
            ':titulo'       => $data['titulo'],
            ':descripcion'  => $data['descripcion'] ?? '',
            ':imagen_url'   => $data['imagen_url'],
            ':enlace'       => $data['enlace'] ?? '',
            ':texto_boton'  => $data['texto_boton'] ?? 'Saber más',
            ':orden'        => $data['orden'] ?? 0,
            ':activo'       => $data['activo'] ?? 1,
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET titulo=:titulo, descripcion=:descripcion, enlace=:enlace, 
             texto_boton=:texto_boton, orden=:orden, activo=:activo WHERE id=:id"
        );
        return $stmt->execute([
            ':titulo'       => $data['titulo'],
            ':descripcion'  => $data['descripcion'] ?? '',
            ':enlace'       => $data['enlace'] ?? '',
            ':texto_boton'  => $data['texto_boton'] ?? 'Saber más',
            ':orden'        => $data['orden'] ?? 0,
            ':activo'       => $data['activo'] ?? 1,
            ':id'           => $id,
        ]);
    }

    public function updateImagen($id, $imagen_url) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET imagen_url=:imagen_url WHERE id=:id");
        return $stmt->execute([':imagen_url' => $imagen_url, ':id' => $id]);
    }

    public function updateEstado($id, $activo) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET activo=:activo WHERE id=:id");
        return $stmt->execute([':activo' => $activo, ':id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}
