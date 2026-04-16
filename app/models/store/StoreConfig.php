<?php
// app/models/StoreConfig.php

require_once '../app/core/DBAdapter.php'; 

class StoreConfig {
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    public function getAll() {
        $sql = "SELECT * FROM configuracion";
        $result = $this->db->query($sql);
        
        $settings = [];
        if($result){
            while($row = $result->fetch_object()){
                $settings[$row->nombre] = $row->valor;
            }
        }
        return (object)$settings;
    }

    public function getValue($key) {
        $sql = "SELECT valor FROM configuracion WHERE nombre = ?";
        $res = $this->db->query($sql, [$key]);
        if($res && $res->num_rows > 0){
            return $res->fetch_object()->valor;
        }
        return null;
    }

    public function getMoneda() {
        return $this->getValue('moneda');
    }
}
