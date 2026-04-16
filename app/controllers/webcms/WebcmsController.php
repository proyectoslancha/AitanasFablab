<?php

class WebcmsController {
    
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        // Solo administradores pueden gestionar el CMS
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/producto/index');
            exit;
        }
    }

    public function index() {
        $cmsModel = new WebContent();
        $secciones = $cmsModel->getAllGroupedBySection();
        
        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';
        
        $page_title = "Portal Web (CMS) - Aitanas Fablab";
        require_once '../app/views/webcms/index.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cms_data'])) {
            $cmsModel = new WebContent();
            
            // Recibimos un array asociativo [clave => valor]
            $data = $_POST['cms_data'];
            
            // Procesar Imagen Custom (Hero)
            if (isset($_FILES['cms_image_hero_image']) && $_FILES['cms_image_hero_image']['error'] == 0) {
                $cloudinary = new CloudinaryService();
                $uploadedUrl = $cloudinary->uploadImage($_FILES['cms_image_hero_image']['tmp_name']);
                if ($uploadedUrl) {
                    $data['hero_image'] = $uploadedUrl;
                }
            }
            
            if ($cmsModel->updateBatch($data)) {
                header('Location: ' . BASE_URL . '/webcms/index?msg=success');
            } else {
                header('Location: ' . BASE_URL . '/webcms/index?msg=error');
            }
            exit;
        }
        
        header('Location: ' . BASE_URL . '/webcms/index');
        exit;
    }
}