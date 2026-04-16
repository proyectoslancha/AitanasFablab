<?php
// app/models/StoreAddress.php

require_once __DIR__ . '/../../core/DBAdapter.php';

class StoreAddress {
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
        
        // Auto-migrate column if missing
        $this->db->query("ALTER TABLE direcciones_envio ADD COLUMN dni VARCHAR(15) NULL AFTER usuario_id");
    }

    /**
     * Save a new shipping address for a user.
     * If es_principal = true, unsets all other principal addresses first.
     */
    public function save($usuario_id, $dni, $nombre, $telefono, $direccion, $ciudad, $provincia, $codigo_postal = null, $es_principal = false) {
        $usuario_id = (int) $usuario_id;
        $dni = $this->db->real_escape_string($dni);
        $nombre = $this->db->real_escape_string($nombre);
        $telefono = $this->db->real_escape_string($telefono);
        $direccion = $this->db->real_escape_string($direccion);
        $ciudad = $this->db->real_escape_string($ciudad);
        $provincia = $this->db->real_escape_string($provincia);
        $codigo_postal = $codigo_postal ? $this->db->real_escape_string($codigo_postal) : null;
        $cp_val = $codigo_postal ? "'$codigo_postal'" : 'NULL';
        $principal = $es_principal ? 1 : 0;

        // If being set as principal, unset all others
        if ($es_principal) {
            $this->db->query("UPDATE direcciones_envio SET es_principal = 0 WHERE usuario_id = $usuario_id");
        }

        $sql = "INSERT INTO direcciones_envio 
                (usuario_id, dni, nombre_destinatario, telefono, direccion, ciudad, provincia, codigo_postal, es_principal, created_at)
                VALUES ($usuario_id, '$dni', '$nombre', '$telefono', '$direccion', '$ciudad', '$provincia', $cp_val, $principal, NOW())";

        $result = $this->db->query($sql);
        return $result ? $this->db->insert_id : false;
    }

    /**
     * Get all saved addresses for a user (most recent first, principal first)
     */
    public function getByUser($usuario_id) {
        $usuario_id = (int) $usuario_id;
        $sql = "SELECT * FROM direcciones_envio WHERE usuario_id = $usuario_id ORDER BY es_principal DESC, created_at DESC";
        return $this->db->query($sql);
    }

    /**
     * Get the principal (default) address for a user
     */
    public function getPrincipal($usuario_id) {
        $usuario_id = (int) $usuario_id;
        $sql = "SELECT * FROM direcciones_envio WHERE usuario_id = $usuario_id ORDER BY es_principal DESC, id DESC LIMIT 1";
        $result = $this->db->query($sql);
        return $result && $result->num_rows > 0 ? $result->fetch_object() : null;
    }

    /**
     * Get a specific address by id (with user ownership check)
     */
    public function getById($id, $usuario_id) {
        $id = (int) $id;
        $usuario_id = (int) $usuario_id;
        $sql = "SELECT * FROM direcciones_envio WHERE id = $id AND usuario_id = $usuario_id LIMIT 1";
        $result = $this->db->query($sql);
        return $result && $result->num_rows > 0 ? $result->fetch_object() : null;
    }

    /**
     * Delete an address by id (with user ownership check)
     */
    public function delete($id, $usuario_id) {
        $id = (int) $id;
        $usuario_id = (int) $usuario_id;
        $sql = "DELETE FROM direcciones_envio WHERE id = $id AND usuario_id = $usuario_id";
        return $this->db->query($sql);
    }

    /**
     * Update phone number in usuarios table
     */
    public function updateUserPhone($usuario_id, $telefono) {
        $usuario_id = (int) $usuario_id;
        $telefono = $this->db->real_escape_string($telefono);
        $sql = "UPDATE usuarios SET telefono = '$telefono' WHERE id = $usuario_id";
        return $this->db->query($sql);
    }
}
