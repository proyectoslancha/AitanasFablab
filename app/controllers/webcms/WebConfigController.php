<?php
// app/controllers/WebConfigController.php

class WebConfigController {

    public function __construct() {
        if (!Utils::isModuleActive('module_webcms')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/producto/index');
            exit;
        }
    }

    public function index() {
        $configModel = new StoreConfig();
        $config = $configModel->getAll();

        $empresaModel = new Empresa();
        $empresa = $empresaModel->obtener();

        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';
        $page_title = "Configuración del Sitio Web";
        require_once '../app/views/webcms/config/index.php';
    }

    public function temas() {
        $configModel = new StoreConfig();
        $config = $configModel->getAll();

        $empresaModel = new Empresa();
        $empresa = $empresaModel->obtener();

        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';
        $page_title = "Personalización y Temas";
        require_once '../app/views/webcms/config/temas.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/webconfig/index');
            return;
        }

        $empresaModel = new Empresa();
        $db = new Database();
        $conn = $db->getConnection();

        // Save company fields via Empresa model
        $datos = [
            'nombre'    => $_POST['nombre'] ?? '',
            'ruc'       => $_POST['ruc'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'telefono'  => $_POST['telefono'] ?? '',
            'email'     => $_POST['email'] ?? '',
            'mensaje'   => $_POST['mensaje'] ?? '',
        ];
        $empresaModel->actualizar($datos);

        // Handle logo upload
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

        // Save dynamic config values (Full Design Lab 4.0 Keys)
        $config_keys = [
            'social_facebook', 'social_instagram', 'social_tiktok', 'social_youtube',
            'footer_descripcion', 'horario_semana', 'horario_sabado',
            'whatsapp_numero', 'whatsapp_texto', 'whatsapp_active',
            'quickview_active', 'recomienda_active', 'historial_active',
            'module_eco_favoritos',
            
            /* BRAND & IDENTITY */
            'theme_color_primary', 'theme_color_secondary', 'theme_color_accent',
            
            /* INTERFACE & SURFACES */
            'theme_color_bg', 'theme_color_bg_alt', 'theme_color_border',
            'theme_color_text', 'theme_color_text_muted', 
            
            /* NAVIGATION & CONVERSION */
            'theme_color_nav_bg', 'theme_color_nav_text', 'theme_color_price',
            
            /* STATES & ALERTS */
            'theme_color_success', 'theme_color_danger', 'theme_color_warning',
            
            /* INDEPENDENT FOOTER */
            'theme_color_footer_bg', 'theme_color_footer_text', 
            'theme_color_footer_link', 'theme_color_footer_hover',
            
            /* ADVANCED UX / SHAPES */
            'theme_radius_level', 'theme_shadow_level',
            'theme_color_selection', 'theme_color_scrollbar', 
            'theme_color_icon', 'theme_color_nav_icon',
            'theme_color_titles', 'theme_color_link'
        ];

        foreach ($config_keys as $key) {
            if (isset($_POST[$key])) {
                $k = addslashes($key);
                $v = addslashes($_POST[$key]);
                $conn->query("INSERT INTO configuracion (nombre, valor) VALUES ('$k','$v') ON DUPLICATE KEY UPDATE valor='$v'");
            }
        }

        $source = $_POST['source'] ?? 'index';
        header('Location: ' . BASE_URL . '/webconfig/' . $source . '?msg=saved');
    }

    public function eliminarLogo() {
        $empresaModel = new Empresa();
        $empresaModel->eliminarLogo();
        header('Location: ' . BASE_URL . '/webconfig/index?msg=logo_deleted');
    }
}