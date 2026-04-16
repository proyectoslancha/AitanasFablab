<?php

class WebSliderController {
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_slider')) {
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
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }

    public function index() {
        $this->checkAdmin();
        $model = new WebSlider();
        $slides = $model->getAll();
        require_once '../app/views/webcms/slider/index.php';
    }

    public function crear() {
        $this->checkAdmin();
        $slide = null;
        require_once '../app/views/webcms/slider/crear.php';
    }

    public function editar($id) {
        $this->checkAdmin();
        $model = new WebSlider();
        $slide = $model->getById($id);
        if (!$slide) {
            header('Location: ' . BASE_URL . '/webslider/index?msg=not_found');
            exit();
        }
        require_once '../app/views/webcms/slider/crear.php';
    }

    public function guardar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: ' . BASE_URL . '/webslider/index');
            exit();
        }

        $id = $_POST['id'] ?? null;
        $data = [
            'titulo'      => $_POST['titulo'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'enlace'      => $_POST['enlace'] ?? '',
            'texto_boton' => $_POST['texto_boton'] ?? 'Saber más',
            'orden'       => $_POST['orden'] ?? 0,
            'activo'      => isset($_POST['activo']) ? 1 : 0,
            'imagen_url'  => $_POST['imagen_actual'] ?? '',
        ];

        // Handle image upload
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $cloudinary = new CloudinaryService();
                $url = $cloudinary->uploadImage($_FILES['imagen']['tmp_name']);
                if ($url) {
                    $data['imagen_url'] = $url;
                }
            }
        }

        if (empty($data['imagen_url'])) {
            header('Location: ' . BASE_URL . '/webslider/' . ($id ? 'editar/' . $id : 'crear') . '?msg=no_image');
            exit();
        }

        $model = new WebSlider();
        if ($id) {
            $model->update($id, $data);
            $model->updateImagen($id, $data['imagen_url']);
        } else {
            $model->create($data);
        }

        header('Location: ' . BASE_URL . '/webslider/index?msg=success');
    }

    public function estado($id, $nuevo) {
        $this->checkAdmin();
        $model = new WebSlider();
        $model->updateEstado($id, $nuevo);
        header('Location: ' . BASE_URL . '/webslider/index?msg=status_updated');
    }

    public function eliminar($id) {
        $this->checkAdmin();
        $model = new WebSlider();
        $model->delete($id);
        header('Location: ' . BASE_URL . '/webslider/index?msg=deleted');
    }
}