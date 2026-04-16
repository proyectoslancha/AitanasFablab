<?php
// app/models/StoreCoupon.php
require_once '../app/core/DBAdapter.php'; 

class StoreCoupon {
    private $id;
    private $codigo;
    private $porcentaje;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function setCodigo($codigo) { $this->codigo = $this->db->real_escape_string($codigo); }
    function setPorcentaje($porcentaje) { $this->porcentaje = $porcentaje; }
    function setId($id) { $this->id = $id; }

    public function getByName(){
        $sql = "SELECT * FROM cupones WHERE codigo = ? AND activo = 1";
        $login = $this->db->query($sql, [$this->codigo]);
        return ($login && $login->num_rows == 1) ? $login->fetch_object() : false;
    }
    
    // Admin methods kept for potential future use or completeness
    public function getAll(){
        $sql = "SELECT * FROM cupones ORDER BY id DESC";
        return $this->db->query($sql);
    }
    public function save(){
        $sql = "INSERT INTO cupones (codigo, porcentaje, activo, created_at) VALUES (?, ?, 1, NOW())";
        return $this->db->query($sql, [$this->codigo, $this->porcentaje]);
    }
    public function delete(){
        $sql = "DELETE FROM cupones WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }
}
