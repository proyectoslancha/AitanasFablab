<?php
// app/models/StoreFavorite.php
require_once '../app/core/DBAdapter.php'; 

class StoreFavorite {
    private $id;
    private $cliente_id;
    private $producto_id;
    private $created_at;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function setCliente_id($cliente_id) { $this->cliente_id = $cliente_id; }
    function setProducto_id($producto_id) { $this->producto_id = $producto_id; }

    public function getAllByUser(){
        $sql = "SELECT p.*, p.precio_venta as precio, f.id as favorito_id FROM favoritos f 
                INNER JOIN productos p ON f.producto_id = p.id 
                WHERE f.cliente_id = ? ORDER BY f.id DESC";
        $productos = $this->db->query($sql, [$this->cliente_id]);
        return $productos;
    }

    public function getAllIdsByUser(){
        $sql = "SELECT producto_id FROM favoritos WHERE cliente_id = ?";
        $res = $this->db->query($sql, [$this->cliente_id]);
        $ids = [];
        if($res && $res->num_rows > 0){
            while($row = $res->fetch_object()){
                $ids[] = $row->producto_id;
            }
        }
        return $ids;
    }

    public function save(){
        // Check if exists
        $sql = "SELECT id FROM favoritos WHERE cliente_id = ? AND producto_id = ?";
        $check = $this->db->query($sql, [$this->cliente_id, $this->producto_id]);
        
        if($check && $check->num_rows > 0){
            // Delete (Toggle)
            $sql_del = "DELETE FROM favoritos WHERE cliente_id = ? AND producto_id = ?";
            $this->db->query($sql_del, [$this->cliente_id, $this->producto_id]);
            return false; // Result is NOT favorite now
        } else {
            // Insert
            $sql_add = "INSERT INTO favoritos (cliente_id, producto_id, created_at) VALUES (?, ?, NOW())";
            $this->db->query($sql_add, [$this->cliente_id, $this->producto_id]);
            return true; // Result IS favorite now
        }
    }
}
