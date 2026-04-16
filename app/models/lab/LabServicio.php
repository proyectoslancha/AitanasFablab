<?php
require_once '../app/core/DBAdapter.php'; 

class LabServicio {
    private $id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $duracion_estimada;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function getId() { return $this->id; }
    function getNombre() { return $this->nombre; }
    function getDescripcion() { return $this->descripcion; }
    function getPrecio() { return $this->precio; }
    function getDuracionEstimada() { return $this->duracion_estimada; }

    function setId($id) { $this->id = $id; }
    function setNombre($nombre) { $this->nombre = $this->db->real_escape_string($nombre); }
    function setDescripcion($descripcion) { $this->descripcion = $this->db->real_escape_string($descripcion); }
    function setPrecio($precio) { $this->precio = $precio; }
    function setDuracionEstimada($duracion_estimada) { $this->duracion_estimada = $this->db->real_escape_string($duracion_estimada); }

    public function getAll() {
        $sql = "SELECT * FROM lab_servicios ORDER BY id ASC";
        return $this->db->query($sql);
    }

    public function getOne() {
        $sql = "SELECT * FROM lab_servicios WHERE id = ?";
        $result = $this->db->query($sql, [$this->id]);
        return $result ? $result->fetch_object() : false;
    }

    public function save() {
        $sql = "INSERT INTO lab_servicios (nombre, descripcion, precio, duracion_estimada) VALUES (?, ?, ?, ?)";
        return $this->db->query($sql, [$this->nombre, $this->descripcion, $this->precio, $this->duracion_estimada]);
    }

    public function edit() {
        $sql = "UPDATE lab_servicios SET nombre=?, descripcion=?, precio=?, duracion_estimada=? WHERE id=?";
        return $this->db->query($sql, [$this->nombre, $this->descripcion, $this->precio, $this->duracion_estimada, $this->id]);
    }

    public function delete() {
        $sql = "DELETE FROM lab_servicios WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }
}
