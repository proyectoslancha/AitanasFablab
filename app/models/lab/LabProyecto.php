<?php
require_once '../app/core/DBAdapter.php'; 

class LabProyecto {
    private $id;
    private $titulo;
    private $descripcion;
    private $imagen;
    private $estado;
    private $fecha;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function getId() { return $this->id; }
    function getTitulo() { return $this->titulo; }
    function getDescripcion() { return $this->descripcion; }
    function getImagen() { return $this->imagen; }
    function getEstado() { return $this->estado; }
    function getFecha() { return $this->fecha; }

    function setId($id) { $this->id = $id; }
    function setTitulo($titulo) { $this->titulo = $this->db->real_escape_string($titulo); }
    function setDescripcion($descripcion) { $this->descripcion = $this->db->real_escape_string($descripcion); }
    function setImagen($imagen) { $this->imagen = $imagen; }
    function setEstado($estado) { $this->estado = $this->db->real_escape_string($estado); }
    function setFecha($fecha) { $this->fecha = $fecha; }

    public function getAll() {
        $sql = "SELECT * FROM lab_proyectos ORDER BY id DESC";
        return $this->db->query($sql);
    }

    public function getActive() {
        $sql = "SELECT * FROM lab_proyectos WHERE estado='activo' ORDER BY id DESC";
        return $this->db->query($sql);
    }

    public function getOne() {
        $sql = "SELECT * FROM lab_proyectos WHERE id = ?";
        $result = $this->db->query($sql, [$this->id]);
        return $result ? $result->fetch_object() : false;
    }

    public function save() {
        $sql = "INSERT INTO lab_proyectos (titulo, descripcion, imagen, estado, fecha) VALUES (?, ?, ?, ?, CURDATE())";
        return $this->db->query($sql, [$this->titulo, $this->descripcion, $this->imagen, $this->estado]);
    }

    public function edit() {
        $sql = "UPDATE lab_proyectos SET titulo=?, descripcion=?, estado=?";
        $params = [$this->titulo, $this->descripcion, $this->estado];
        if($this->imagen != null){
            $sql .= ", imagen=?";
            $params[] = $this->imagen;
        }
        $sql .= " WHERE id=?";
        $params[] = $this->id;
        return $this->db->query($sql, $params);
    }

    public function delete() {
        $sql = "DELETE FROM lab_proyectos WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }
}
