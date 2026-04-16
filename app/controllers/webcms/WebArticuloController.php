<?php

class WebArticuloController {
    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_blog')) {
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

    // Listado de Artículos (Admin)
    public function index() {
        $this->checkAdmin();
        $model = new WebArticulo();
        $articulos = $model->getAll();
        
        $page_title = "Gestión de Blog - Aitanas Fablab";
        require_once '../app/views/webcms/blog/index.php';
    }

    // Formulario Crear
    public function crear() {
        $this->checkAdmin();
        $page_title = "Nuevo Artículo - Aitanas Fablab";
        require_once '../app/views/webcms/blog/crear.php';
    }
    
    // Formulario Editar
    public function editar($id) {
        $this->checkAdmin();
        $model = new WebArticulo();
        $articulo = $model->getById($id);
        
        if (!$articulo) {
            header('Location: ' . BASE_URL . '/webarticulo/index?msg=not_found');
            exit();
        }
        
        $page_title = "Editar Artículo - Aitanas Fablab";
        require_once '../app/views/webcms/blog/crear.php';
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
        return null; // En caso de fallo
    }

    // Guardar (Crear o Actualizar)
    public function guardar() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new WebArticulo();
            
            $id = $_POST['id'] ?? null;
            $titulo = $_POST['titulo'] ?? '';
            $slug = $this->crearSlug($titulo);
            
            // Avoid duplicate slugs by appending time if creating new
            if (!$id) {
                $slug .= '-' . time();
            }

            $datos = [
                'titulo' => $titulo,
                'slug' => $slug,
                'resumen' => $_POST['resumen'] ?? '',
                'contenido' => $_POST['contenido'] ?? '',
                'estado' => $_POST['estado'] ?? 'borrador',
                'imagen_portada' => '' // Se llenará si se sube
            ];
            
            // Subida de imagen
            if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] == 0) {
                $img_url = $this->subirImagen($_FILES['imagen_portada']);
                if ($img_url) {
                    $datos['imagen_portada'] = $img_url;
                }
            }
            
            if ($id) {
                // Actualizar
                $res = $model->update($id, $datos);
                $msg = $res ? 'updated' : 'error';
            } else {
                // Crear nuevo
                $res = $model->create($datos);
                $msg = $res ? 'created' : 'error';
            }
            
            header("Location: " . BASE_URL . "/webarticulo/index?msg=$msg");
        } else {
            header('Location: ' . BASE_URL . '/webarticulo/index');
        }
    }

    // Eliminar
    public function eliminar($id) {
        $this->checkAdmin();
        $model = new WebArticulo();
        
        $art = $model->getById($id);
        if ($art) {
            // Eliminar imagen si existe y es local
            if (!empty($art['imagen_portada']) && strpos($art['imagen_portada'], 'http') !== 0) {
                $pathFile = '../public/' . $art['imagen_portada'];
                if(file_exists($pathFile)) {
                    unlink($pathFile);
                }
            }
            $model->delete($id);
        }
        
        header('Location: ' . BASE_URL . '/webarticulo/index?msg=deleted');
    }
    
    // Cambiar estado publicado/borrador rápidamente
    public function estado($id, $estado_nuevo) {
        $this->checkAdmin();
        $model = new WebArticulo();
        if (in_array($estado_nuevo, ['publicado', 'borrador'])) {
            $model->updateEstado($id, $estado_nuevo);
        }
        header('Location: ' . BASE_URL . '/webarticulo/index?msg=status_updated');
    }
}
?>