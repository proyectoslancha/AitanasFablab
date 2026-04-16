<?php

class WebGaleriaController {
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_galeria')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }

    
    private function checkAdmin() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }

    public function index() {
        $this->checkAdmin();
        $model = new WebGaleria();
        $imagenes = $model->getAll();
        
        $page_title = "Gestión de Galería (Home) - Aitanas Fablab";
        require_once '../app/views/webcms/galeria/index.php';
    }

    public function guardar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['imagen'])) {
            $titulo = $_POST['titulo'] ?? '';
            $file = $_FILES['imagen'];
            
            // Validate Image
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed) && $file['error'] === 0) {
                // Cloudinary Upload
                $cloudinary = new CloudinaryService();
                $uploadedUrl = $cloudinary->uploadImage($file['tmp_name']);
                
                if ($uploadedUrl) {
                    $model = new WebGaleria();
                    if ($model->create($titulo, $uploadedUrl)) {
                        header('Location: ' . BASE_URL . '/webgaleria/index?msg=success');
                    } else {
                        header('Location: ' . BASE_URL . '/webgaleria/index?msg=db_error');
                    }
                } else {
                    header('Location: ' . BASE_URL . '/webgaleria/index?msg=upload_error');
                }
            } else {
                header('Location: ' . BASE_URL . '/webgaleria/index?msg=invalid_file');
            }
        } else {
            header('Location: ' . BASE_URL . '/webgaleria/index');
        }
    }

    public function actualizar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $id = $_POST['id'];
            $titulo = $_POST['titulo'] ?? '';

            $model = new WebGaleria();
            if ($model->update($id, $titulo)) {
                header('Location: ' . BASE_URL . '/webgaleria/index?msg=updated');
            } else {
                header('Location: ' . BASE_URL . '/webgaleria/index?msg=db_error');
            }
        } else {
            header('Location: ' . BASE_URL . '/webgaleria/index');
        }
    }

    public function eliminar($id) {
        $this->checkAdmin();
        $model = new WebGaleria();
        
        $img = $model->getById($id);
        if ($img) {
            // Eliminar archivo fisicamente solo si es un archivo local
            if(strpos($img['imagen_url'], 'http') !== 0) {
                $pathFile = '../public/' . $img['imagen_url'];
                if(file_exists($pathFile)) {
                    unlink($pathFile);
                }
            }
            $model->delete($id);
        }
        
        header('Location: ' . BASE_URL . '/webgaleria/index?msg=deleted');
    }

    public function estado($id, $estado_nuevo) {
        $this->checkAdmin();
        $model = new WebGaleria();
        $model->updateEstado($id, $estado_nuevo);
        header('Location: ' . BASE_URL . '/webgaleria/index?msg=status_updated');
    }
}
?>