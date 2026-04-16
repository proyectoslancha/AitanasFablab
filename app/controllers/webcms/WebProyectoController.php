<?php

class WebProyectoController {
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_proyectos')) {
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

    // Listado de Proyectos (Admin)
    public function index() {
        $this->checkAdmin();
        $model = new WebProyecto();
        $proyectos = $model->getAll();
        
        $page_title = "Gestión de Portafolio - Aitanas Fablab";
        require_once '../app/views/webcms/portafolio/index.php';
    }

    // Formulario Crear
    public function crear() {
        $this->checkAdmin();
        $page_title = "Nuevo Proyecto - Aitanas Fablab";
        require_once '../app/views/webcms/portafolio/crear.php';
    }
    
    // Formulario Editar
    public function editar($id) {
        $this->checkAdmin();
        $model = new WebProyecto();
        $proyecto = $model->getById($id);
        
        if (!$proyecto) {
            header('Location: ' . BASE_URL . '/webproyecto/index?msg=not_found');
            exit();
        }
        
        $page_title = "Editar Proyecto - Aitanas Fablab";
        require_once '../app/views/webcms/portafolio/crear.php';
    }

    // Funciones Auxiliares
    private function crearSlug($cadena) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $cadena))));
        return $slug;
    }
    
    private function subirImagen($file) {
        if ($file['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $cloudinary = new CloudinaryService();
                $uploadedUrl = $cloudinary->uploadImage($file['tmp_name']);
                if ($uploadedUrl) {
                    return $uploadedUrl;
                }
            }
        }
        return null; 
    }

    // Guardar (Crear o Actualizar)
    public function guardar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new WebProyecto();
            
            $id = $_POST['id'] ?? null;
            $titulo = $_POST['titulo'] ?? '';
            $slug = $this->crearSlug($titulo);
            
            if (!$id) {
                $slug .= '-' . time();
            }

            $datos = [
                'titulo' => $titulo,
                'slug' => $slug,
                'cliente' => $_POST['cliente'] ?? '',
                'descripcion_corta' => $_POST['descripcion_corta'] ?? '',
                'contenido' => $_POST['contenido'] ?? '',
                'fecha_proyecto' => $_POST['fecha_proyecto'] ?? null,
                'estado' => $_POST['estado'] ?? 'borrador',
                'imagen_principal' => '' 
            ];
            
            // Subida de imagen
            if (isset($_FILES['imagen_principal']) && $_FILES['imagen_principal']['error'] == 0) {
                $img_url = $this->subirImagen($_FILES['imagen_principal']);
                if ($img_url) {
                    $datos['imagen_principal'] = $img_url;
                }
            }
            
            if ($id) {
                $res = $model->update($id, $datos);
                $msg = $res ? 'updated' : 'error';
            } else {
                $res = $model->create($datos);
                $msg = $res ? 'created' : 'error';
            }
            
            header("Location: " . BASE_URL . "/webproyecto/index?msg=$msg");
        } else {
            header('Location: ' . BASE_URL . '/webproyecto/index');
        }
    }

    // Eliminar
    public function eliminar($id) {
        $this->checkAdmin();
        $model = new WebProyecto();
        
        $proy = $model->getById($id);
        if ($proy) {
            // Eliminar imagen si existe y es local
            if (!empty($proy['imagen_principal']) && strpos($proy['imagen_principal'], 'http') !== 0) {
                $pathFile = '../public/' . $proy['imagen_principal'];
                if(file_exists($pathFile)) {
                    unlink($pathFile);
                }
            }
            $model->delete($id);
        }
        
        header('Location: ' . BASE_URL . '/webproyecto/index?msg=deleted');
    }
    
    // Cambiar estado publicado/borrador rápidamente
    public function estado($id, $estado_nuevo) {
        $this->checkAdmin();
        $model = new WebProyecto();
        if (in_array($estado_nuevo, ['publicado', 'borrador'])) {
            $model->updateEstado($id, $estado_nuevo);
        }
        header('Location: ' . BASE_URL . '/webproyecto/index?msg=status_updated');
    }
}
?>