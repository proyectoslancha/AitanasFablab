<?php
// app/controllers/admin/ModulosController.php

class ModulosController {

    public function __construct() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/producto/index');
            exit;
        }
    }

    public function index() {
        header('Location: ' . BASE_URL . '/modulos/ver/ecommerce');
        exit;
    }

    public function ver($categoria = 'ecommerce') {
        $db = new \Database();
        $conn = $db->getConnection();
        
        $modulos = [];
        $res = $conn->query("SELECT nombre, valor FROM configuracion WHERE nombre LIKE 'module_%'");
        if ($res) {
            while ($row = $res->fetch(PDO::FETCH_OBJ)) {
                $modulos[$row->nombre] = $row->valor == '1';
            }
        }
        
        require_once '../app/views/admin/modulos/index.php';
    }

    public function toggle() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['modulo'])) {
            $modulo = $_POST['modulo'];
            $estado = isset($_POST['estado']) && $_POST['estado'] == '1' ? '1' : '0';
            
            // Validar seguridad
            $valid_modules = [
                'module_ecommerce', 'module_eco_mensajeria',
                'module_eco_reviews', 'module_eco_cupones', 'module_eco_reportes',
                'module_webcms', 'module_web_faq', 'module_web_galeria',
                'module_web_blog', 'module_web_proyectos',
                'module_merma', 'module_etiquetas', 'module_compras', 'module_ope_proveedores'
            ];
            if(in_array($modulo, $valid_modules)) {
                $db = new \Database();
                $conn = $db->getConnection();
                
                $stmt = $conn->prepare("UPDATE configuracion SET valor = :estado WHERE nombre = :modulo");
                if($stmt->execute([':estado' => $estado, ':modulo' => $modulo])) {
                    echo json_encode(['status' => 'success', 'module' => $modulo, 'state' => $estado]);
                    exit;
                }
            }
        }
        echo json_encode(['status' => 'error']);
        exit;
    }
}
