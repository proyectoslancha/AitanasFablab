<?php
// app/models/StoreMessage.php
require_once '../app/core/DBAdapter.php'; 

class StoreMessage {
    private $id;
    private $nombre;
    private $email;
    private $asunto;
    private $mensaje;
    private $estado;
    private $db;

    private $is_starred;
    private $is_deleted;

    private $user_id;
    private $parent_id;
    private $sender_type;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function setNombre($nombre) { $this->nombre = $this->db->real_escape_string($nombre); }
    function setEmail($email) { $this->email = $this->db->real_escape_string($email); }
    function setAsunto($asunto) { $this->asunto = $this->db->real_escape_string($asunto); }
    function setMensaje($mensaje) { $this->mensaje = $this->db->real_escape_string($mensaje); }
    function setId($id) { $this->id = $id; }
    function setIsStarred($is_starred) { $this->is_starred = $is_starred; }
    function setIsDeleted($is_deleted) { $this->is_deleted = $is_deleted; }
    
    public function getById($id){
        $sql = "SELECT * FROM mensajes WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    function setUserId($user_id) { $this->user_id = $user_id; }
    function setParentId($parent_id) { $this->parent_id = $parent_id; }
    function setSenderType($sender_type) { $this->sender_type = $sender_type; }

    public function save(){
        $user_id_val = !empty($this->user_id) ? $this->user_id : null;
        $parent_id_val = !empty($this->parent_id) ? $this->parent_id : null;
        $sender_type_val = !empty($this->sender_type) ? $this->sender_type : 'user';

        $sql = "INSERT INTO mensajes (nombre, email, asunto, mensaje, estado, is_starred, is_deleted, user_id, parent_id, sender_type, created_at) 
                VALUES (?, ?, ?, ?, 'no_leido', 0, 0, ?, ?, ?, NOW())";
        return $this->db->query($sql, [$this->nombre, $this->email, $this->asunto, $this->mensaje, $user_id_val, $parent_id_val, $sender_type_val]);
    }
    
    public function getThread($parent_id){
         // Get the thread: parent message OR any message where parent_id matches
         // Update: Also get grandchildren (replies to replies) to cover legacy data or accidental nesting
         $parent_id = (int)$parent_id;
         $sql = "SELECT * FROM mensajes 
                 WHERE id = ? 
                    OR parent_id = ? 
                    OR parent_id IN (SELECT id FROM mensajes WHERE parent_id = ?)
                 ORDER BY created_at ASC";
         return $this->db->query($sql, [$parent_id, $parent_id, $parent_id]);
    }
    
    public function getUserThreads($user_id){
        // Get all parent messages initiated by user
        $sql = "SELECT * FROM mensajes WHERE user_id = ? AND parent_id IS NULL ORDER BY created_at DESC";
        return $this->db->query($sql, [$user_id]);
    }

    public function getInbox(){
        $sql = "SELECT * FROM mensajes WHERE is_deleted = 0 AND parent_id IS NULL ORDER BY created_at DESC";
        return $this->db->query($sql);
    }

    public function getStarred(){
        $sql = "SELECT * FROM mensajes WHERE is_starred = 1 AND is_deleted = 0 AND parent_id IS NULL ORDER BY id DESC";
        return $this->db->query($sql);
    }

    public function getTrash(){
        $sql = "SELECT * FROM mensajes WHERE is_deleted = 1 AND parent_id IS NULL ORDER BY id DESC";
        return $this->db->query($sql);
    }
    
    public function search($query){
        $sql = "SELECT * FROM mensajes WHERE (nombre LIKE ? OR email LIKE ? OR asunto LIKE ? OR mensaje LIKE ?) AND is_deleted = 0 AND parent_id IS NULL ORDER BY id DESC";
        $param = "%$query%";
        return $this->db->query($sql, [$param, $param, $param, $param]);
    }
    
    public function markAsRead(){
        $sql = "UPDATE mensajes SET estado='leido' WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }

    public function toggleReadStatus(){
        $sql = "UPDATE mensajes SET estado = IF(estado='leido', 'no_leido', 'leido') WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }

    public function toggleStar(){
        // Toggle current state
        $sql = "UPDATE mensajes SET is_starred = NOT is_starred WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }

    public function softDelete(){
        $sql = "UPDATE mensajes SET is_deleted = 1 WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }
    
    public function restore(){
        $sql = "UPDATE mensajes SET is_deleted = 0 WHERE id=?";
        return $this->db->query($sql, [$this->id]);
    }
}
