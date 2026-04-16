<?php
// app/models/StoreCategory.php

require_once '../app/core/DBAdapter.php'; 

class StoreCategory {
    public $id;
    public $nombre;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function getId() { return $this->id; }
    function getNombre() { return $this->nombre; }
    function setId($id) { $this->id = $id; }
    function setNombre($nombre) { $this->nombre = $this->db->real_escape_string($nombre); }

    public function getAll() {
        return $this->db->query("SELECT * FROM categorias ORDER BY id ASC");
    }

    public function getOne(){
        $sql = "SELECT * FROM categorias WHERE id={$this->id}";
        $res = $this->db->query($sql);
        return $res ? $res->fetch_object() : null;
    }

    // Methods save/edit can remain or be removed if managed by admin panel only.
    // Keeping for completeness but likely unused by frontend.
    public function save(){
        $sql = "INSERT INTO categorias VALUES(NULL, '{$this->nombre}');";
        return $this->db->query($sql);
    }
    
    public function edit(){
        $sql = "UPDATE categorias SET nombre='{$this->nombre}' WHERE id={$this->id}";
        return $this->db->query($sql);
    }

    public function delete(){
        $sql = "DELETE FROM categorias WHERE id={$this->id}";
        return $this->db->query($sql);
    }
}
