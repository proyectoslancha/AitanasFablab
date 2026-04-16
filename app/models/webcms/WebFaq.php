<?php
// app/models/WebFaq.php
require_once '../app/core/DBAdapter.php';

class WebFaq {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = new DBAdapter($database->getConnection());
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM web_faqs ORDER BY orden ASC, id ASC");
    }

    public function getActivos() {
        return $this->db->query("SELECT * FROM web_faqs WHERE activo = 1 ORDER BY orden ASC, id ASC");
    }

    public function getById($id) {
        $id = (int)$id;
        return $this->db->query("SELECT * FROM web_faqs WHERE id = ?", [$id]);
    }

    public function create($data) {
        $pregunta  = $data['pregunta'];
        $respuesta = $data['respuesta'];
        $orden     = (int)($data['orden'] ?? 0);
        $activo    = isset($data['activo']) ? 1 : 0;
        return $this->db->query("INSERT INTO web_faqs (pregunta, respuesta, orden, activo) VALUES (?, ?, ?, ?)", [$pregunta, $respuesta, $orden, $activo]);
    }

    public function update($id, $data) {
        $id        = (int)$id;
        $pregunta  = $data['pregunta'];
        $respuesta = $data['respuesta'];
        $orden     = (int)($data['orden'] ?? 0);
        $activo    = isset($data['activo']) ? 1 : 0;
        return $this->db->query("UPDATE web_faqs SET pregunta=?, respuesta=?, orden=?, activo=? WHERE id=?", [$pregunta, $respuesta, $orden, $activo, $id]);
    }

    public function delete($id) {
        $id = (int)$id;
        return $this->db->query("DELETE FROM web_faqs WHERE id=?", [$id]);
    }
}
