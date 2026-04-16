<?php

class WebServicioController {
    
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_servicios')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!Utils::isModuleActive('module_webcms')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }

    private function checkAdmin() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/producto/index');
            exit;
        }
    }

    public function index() {
        $this->checkAdmin();
        $model = new WebServicio();
        $servicios = $model->getAll();
        
        $page_title = "Gestión de Servicios - Aitanas Fablab";
        require_once '../app/views/webcms/servicios/index.php';
    }

    public function crear() {
        $this->checkAdmin();
        $page_title = "Nuevo Servicio - Aitanas Fablab";
        // Re-usaremos crear.php para editar también
        require_once '../app/views/webcms/servicios/crear.php';
    }

    public function editar($id) {
        $this->checkAdmin();
        $model = new WebServicio();
        $servicio = $model->getById($id);
        
        if (!$servicio) {
            header('Location: ' . BASE_URL . '/webservicio/index');
            exit;
        }
        
        $page_title = "Editar Servicio - Aitanas Fablab";
        require_once '../app/views/webcms/servicios/crear.php';
    }

    public function guardar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new WebServicio();

            // --- Handle image upload ---
            $imagen = '';
            if (!empty($_FILES['imagen']['name'])) {
                $uploadDir = '../public/assets/img/servicios/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $ext      = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
                $allowed  = ['jpg','jpeg','png','webp','gif'];
                if (in_array($ext, $allowed) && $_FILES['imagen']['error'] === 0) {
                    $filename = 'srv_' . time() . '_' . uniqid() . '.' . $ext;
                    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $filename)) {
                        $imagen = $filename;
                    }
                }
            }

            $datos = [
                'titulo'            => trim($_POST['titulo'] ?? ''),
                'descripcion_corta' => trim($_POST['descripcion_corta'] ?? ''),
                'descripcion_larga' => trim($_POST['descripcion_larga'] ?? ''),
                'icono'             => trim($_POST['icono'] ?? 'bi-box'),
                'precio_desde'      => !empty($_POST['precio_desde']) ? (float)$_POST['precio_desde'] : null,
                'whatsapp_msg'      => trim($_POST['whatsapp_msg'] ?? ''),
                'enlace'            => trim($_POST['enlace'] ?? ''),
                'imagen'            => $imagen,
            ];

            if (isset($_POST['id']) && !empty($_POST['id'])) {
                if ($model->update($_POST['id'], $datos)) {
                    header('Location: ' . BASE_URL . '/webservicio/index?msg=updated');
                } else {
                    header('Location: ' . BASE_URL . '/webservicio/index?msg=db_error');
                }
            } else {
                if ($model->create($datos)) {
                    header('Location: ' . BASE_URL . '/webservicio/index?msg=success');
                } else {
                    header('Location: ' . BASE_URL . '/webservicio/index?msg=db_error');
                }
            }
            exit;
        } else {
            header('Location: ' . BASE_URL . '/webservicio/index');
        }
    }

    public function estado($id, $estado) {
        $this->checkAdmin();
        $model = new WebServicio();
        if ($model->updateEstado($id, $estado)) {
            header('Location: ' . BASE_URL . '/webservicio/index?msg=status_updated');
        } else {
            header('Location: ' . BASE_URL . '/webservicio/index?msg=db_error');
        }
    }

    public function eliminar($id) {
        $this->checkAdmin();
        $model = new WebServicio();
        
        if ($model->delete($id)) {
            header('Location: ' . BASE_URL . '/webservicio/index?msg=deleted');
        } else {
            header('Location: ' . BASE_URL . '/webservicio/index?msg=db_error');
        }
    }
}
?>