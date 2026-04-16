<?php
require_once '../app/core/Database.php';

class Empresa {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // OBTENER DATOS (Transformed from Key-Value)
    public function obtener() {
        $sql = "SELECT nombre, valor FROM configuracion";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $empresa = [
            'nombre' => '',
            'ruc' => '',
            'direccion' => '',
            'telefono' => '',
            'email' => '',
            'mensaje_ticket' => '',
            'moneda' => 'S/',
            'logo' => ''
        ];

        foreach ($rows as $row) {
            // Map db keys to internal keys
            switch($row['nombre']) {
                case 'nombre_empresa': $empresa['nombre'] = $row['valor']; break;
                case 'ruc': $empresa['ruc'] = $row['valor']; break;
                case 'direccion': $empresa['direccion'] = $row['valor']; break;
                case 'telefono': $empresa['telefono'] = $row['valor']; break;
                case 'email': $empresa['email'] = $row['valor']; break;
                case 'mensaje_ticket': $empresa['mensaje_ticket'] = $row['valor']; break;
                case 'moneda': $empresa['moneda'] = $row['valor']; break;
                case 'logo': $empresa['logo'] = $row['valor']; break;
            }
        }
        return $empresa;
    }

    // ACTUALIZAR DATOS
    public function actualizar($datos) {
        try {
            $this->conn->beginTransaction();
            
            $sql = "UPDATE configuracion SET valor = :val WHERE nombre = :nom";
            $stmt = $this->conn->prepare($sql);

            $map = [
                'nombre_empresa' => $datos['nombre'],
                'ruc' => $datos['ruc'],
                'direccion' => $datos['direccion'],
                'telefono' => $datos['telefono'],
                'email' => $datos['email'],
                'mensaje_ticket' => $datos['mensaje']
            ];

            foreach($map as $key => $val) {
                $stmt->execute([':val' => $val, ':nom' => $key]);
            }
            
            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // ACTUALIZAR SOLO LOGO
    public function actualizarLogo($logoUrl) {
        $stmt = $this->conn->prepare(
            "INSERT INTO configuracion (nombre, valor) VALUES ('logo', :val)
             ON DUPLICATE KEY UPDATE valor = :val"
        );
        return $stmt->execute([':val' => $logoUrl]);
    }

    // ELIMINAR LOGO (resetear a vacío)
    public function eliminarLogo() {
        $stmt = $this->conn->prepare(
            "UPDATE configuracion SET valor = '' WHERE nombre = 'logo'"
        );
        return $stmt->execute();
    }
}