<?php
// app/controllers/StoreErrorController.php

class StoreErrorController{
    public function index(){
        echo "<h1>404</h1>";
    }

    public function update_messages_table(){
        // V1 update - already done
    }

    public function update_messages_table_v2(){
        require_once '../app/core/Database.php';
        $db = new Database();
        $conn = $db->getConnection();
        try {
            $sql = "ALTER TABLE mensajes ADD user_id INT(255) NULL, ADD parent_id INT(255) NULL, ADD sender_type ENUM('user', 'admin') DEFAULT 'user'";
            $conn->exec($sql);
            echo "Messages table updated successfully (v2).";
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
