<?php

class ConfigController {

    public function __construct() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/ventas');
            exit;
        }
    }

    public function index() {
        $empresaModel = new Empresa();
        $datos = $empresaModel->obtener();
        require_once '../app/views/admin/config/index.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $empresaModel = new Empresa();

            $datos = [
                'nombre'   => $_POST['nombre'],
                'ruc'      => $_POST['ruc'],
                'direccion'=> $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email'    => $_POST['email'],
                'mensaje'  => $_POST['mensaje']
            ];

            $empresaModel->actualizar($datos);

            // Handle logo upload separately
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'];
                $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $cloudinary = new CloudinaryService();
                    $url = $cloudinary->uploadImage($_FILES['logo']['tmp_name']);
                    if ($url) {
                        $empresaModel->actualizarLogo($url);
                    }
                }
            }

            header('Location: ' . BASE_URL . '/config/index?msg=success');
        }
    }

    public function eliminarLogo() {
        $empresaModel = new Empresa();
        $empresaModel->eliminarLogo();
        header('Location: ' . BASE_URL . '/config/index?msg=logo_deleted');
    }
}