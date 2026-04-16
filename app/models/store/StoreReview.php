<?php
// app/models/StoreReview.php
require_once '../app/core/DBAdapter.php'; 

class StoreReview {
    private $cliente_id;
    private $producto_id;
    private $nota;
    private $comentario;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function setCliente_id($id) { $this->cliente_id = $id; }
    function setProducto_id($id) { $this->producto_id = $id; }
    function setNota($nota) { $this->nota = $nota; }
    function setComentario($comentario) { $this->comentario = $this->db->real_escape_string($comentario); }

    public function save(){
        $sql = "INSERT INTO valoraciones (cliente_id, producto_id, nota, comentario, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        return $this->db->query($sql, [$this->cliente_id, $this->producto_id, $this->nota, $this->comentario]);
    }
    
    public function getByProducto(){
        $sql = "SELECT v.*, c.nombre, c.imagen FROM valoraciones v 
                INNER JOIN clientes c ON v.cliente_id = c.id 
                WHERE v.producto_id = ? ORDER BY v.id DESC";
        return $this->db->query($sql, [$this->producto_id]);
    }

    public function getMedia(){
        $sql = "SELECT AVG(nota) as media, COUNT(id) as total FROM valoraciones WHERE producto_id = ?";
        $stats = $this->db->query($sql, [$this->producto_id]);
        return $stats ? $stats->fetch_object() : null;
    }
}
