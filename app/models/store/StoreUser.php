<?php
// app/models/StoreUser.php

require_once '../app/core/DBAdapter.php'; 

class StoreUser {
    private $id;
    private $nombre;
    private $apellidos;
    private $email;
    private $password;
    private $rol;
    private $imagen;
    private $token_reset;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    function getId() { return $this->id; }
    function getNombre() { return $this->nombre; }
    function getApellidos() { return $this->apellidos; }
    function getEmail() { return $this->email; }
    function getRol() { return 'user'; }
    function getImagen() { return $this->imagen; }

    function setId($id) { $this->id = $id; }
    function setNombre($nombre) { $this->nombre = $this->db->real_escape_string($nombre); }
    function setApellidos($apellidos) { $this->apellidos = $this->db->real_escape_string($apellidos); }
    function setEmail($email) { $this->email = $this->db->real_escape_string($email); }
    function setPassword($password) { $this->password = $password; }
    function setImagen($imagen) { $this->imagen = $imagen; }
    function setTokenReset($token) { $this->token_reset = $token; }

    public function save() {
        $nombre = !empty($this->nombre) ? $this->nombre : '';
        $apellidos = !empty($this->apellidos) ? $this->apellidos : '';
        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, rol, imagen, activo) 
                VALUES (?, ?, ?, ?, 'user', ?, 1)";
        $save = $this->db->query($sql, [$nombre, $apellidos, $this->email, $this->password, $this->imagen]);
        return $save ? true : false;
    }

    public function login($email, $password) {
        // UNIFIED LOGIN: Use 'usuarios' table instead of 'clientes'
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $login = $this->db->query($sql, [$email]);
        
        if ($login && $login->num_rows == 1) {
            $usuario = $login->fetch_object();
            
            // Verify password
            if (password_verify($password, $usuario->password)) {
                return $usuario;
            }
        }
        return false;
    }

    public function getOne($id){
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        return $result ? $result->fetch_object() : false;
    }

    public function getByEmail($email) {
        $result = $this->db->query("SELECT * FROM usuarios WHERE email = ? LIMIT 1", [$email]);
        return ($result && $result->num_rows == 1) ? $result->fetch_object() : false;
    }

    public function update() {
        $sql = "UPDATE usuarios SET nombre=?, apellidos=?, email=?";
        $params = [$this->nombre, $this->apellidos, $this->email];
        if($this->password != null){
            $sql .= ", password=?";
            $params[] = $this->password;
        }
        if($this->imagen != null){
            $sql .= ", imagen=?";
            $params[] = $this->imagen;
        }
        $sql .= " WHERE id=?";
        $params[] = $this->id;
        return $this->db->query($sql, $params);
    }

    public function getByToken(){
        $sql = "SELECT * FROM usuarios WHERE token_reset = ?";
        $result = $this->db->query($sql, [$this->token_reset]);
        return $result && $result->num_rows == 1 ? $result->fetch_object() : false;
    }

    public function saveToken(){
        $sql = "UPDATE usuarios SET token_reset=? WHERE email=?";
        return $this->db->query($sql, [$this->token_reset, $this->email]);
    }

    public function updatePasswordByToken(){
        $sql = "UPDATE usuarios SET password=?, token_reset=NULL WHERE token_reset=?";
        return $this->db->query($sql, [$this->password, $this->token_reset]);
    }
}
