<?php
require_once '../app/core/DBAdapter.php'; 

class LabCita {
    private $id;
    private $usuario_id;
    private $servicio_id;
    private $fecha_hora;
    private $estado;
    private $notas;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function getId() { return $this->id; }
    function getUsuarioId() { return $this->usuario_id; }
    function getServicioId() { return $this->servicio_id; }
    function getFechaHora() { return $this->fecha_hora; }
    function getEstado() { return $this->estado; }
    function getNotas() { return $this->notas; }

    function setId($id) { $this->id = $id; }
    function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }
    function setServicioId($servicio_id) { $this->servicio_id = $servicio_id; }
    function setFechaHora($fecha_hora) { $this->fecha_hora = $fecha_hora; }
    function setEstado($estado) { $this->estado = $this->db->real_escape_string($estado); }
    function setNotas($notas) { $this->notas = $this->db->real_escape_string($notas); }

    public function getAll() {
        $sql = "SELECT c.*, s.nombre as servicio, u.nombre as usuario, u.email 
                FROM lab_citas c 
                INNER JOIN lab_servicios s ON c.servicio_id = s.id 
                INNER JOIN usuarios u ON c.usuario_id = u.id 
                ORDER BY c.fecha_hora DESC";
        return $this->db->query($sql);
    }

    public function getAllByUser() {
        $sql = "SELECT c.*, s.nombre as servicio, s.precio, s.duracion_estimada 
                FROM lab_citas c 
                INNER JOIN lab_servicios s ON c.servicio_id = s.id 
                WHERE c.usuario_id = ? 
                ORDER BY c.fecha_hora DESC";
        return $this->db->query($sql, [$this->usuario_id]);
    }

    public function getOne() {
        $sql = "SELECT * FROM lab_citas WHERE id = ?";
        $result = $this->db->query($sql, [$this->id]);
        return $result ? $result->fetch_object() : false;
    }

    public function save() {
        $sql = "INSERT INTO lab_citas (usuario_id, servicio_id, fecha_hora, estado, notas, created_at) VALUES (?, ?, ?, 'pendiente', ?, NOW())";
        return $this->db->query($sql, [$this->usuario_id, $this->servicio_id, $this->fecha_hora, $this->notas]);
    }

    public function edit() {
        $sql = "UPDATE lab_citas SET estado=? WHERE id=?";
        return $this->db->query($sql, [$this->estado, $this->id]);
    }
}
