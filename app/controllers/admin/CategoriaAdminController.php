<?php

class CategoriaAdminController {

    public function __construct() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    // Listar todas las categorías
    public function index() {
        $model = new StoreCategory();
        $categorias = $model->getAll(); // returns mysqli result
        $lista = [];
        while ($cat = $categorias->fetch_assoc()) {
            $lista[] = $cat;
        }
        require_once '../app/views/admin/categorias/index.php';
    }

    // Formulario crear
    public function crear() {
        $categoria = null;
        require_once '../app/views/admin/categorias/form.php';
    }

    // Formulario editar
    public function editar() {
        $id = (int)($_GET['id'] ?? 0);
        $model = new StoreCategory();
        $model->setId($id);
        $categoria = $model->getOne();
        if (!$categoria) {
            header('Location: ' . BASE_URL . '/categoriaadmin/index');
            exit;
        }
        require_once '../app/views/admin/categorias/form.php';
    }

    // Guardar (crear o actualizar)
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/categoriaadmin/index');
            exit;
        }

        $id          = (int)($_POST['id'] ?? 0);
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $icono       = trim($_POST['icono'] ?? 'bi-grid');
        $activo      = isset($_POST['activo']) ? 1 : 0;

        if (empty($nombre)) {
            header('Location: ' . BASE_URL . '/categoriaadmin/index?error=nombre_requerido');
            exit;
        }

        require_once '../app/core/Database.php';
        $db   = new Database();
        $conn = $db->getConnection();

        if ($id > 0) {
            // UPDATE
            $stmt = $conn->prepare("UPDATE categorias SET nombre=?, descripcion=?, icono=?, activo=? WHERE id=?");
            $stmt->execute([$nombre, $descripcion, $icono, $activo, $id]);
        } else {
            // INSERT
            $stmt = $conn->prepare("INSERT INTO categorias (nombre, descripcion, icono, activo) VALUES (?,?,?,?)");
            $stmt->execute([$nombre, $descripcion, $icono, 1]);
        }

        header('Location: ' . BASE_URL . '/categoriaadmin/index?msg=guardado');
        exit;
    }

    // Cambiar estado activo/inactivo
    public function toggleEstado() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { header('Location: ' . BASE_URL . '/categoriaadmin/index'); exit; }

        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();
        $conn->exec("UPDATE categorias SET activo = NOT activo WHERE id = $id");
        header('Location: ' . BASE_URL . '/categoriaadmin/index?msg=estado_cambiado');
        exit;
    }

    // Eliminar
    public function eliminar() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { header('Location: ' . BASE_URL . '/categoriaadmin/index'); exit; }

        // Comprobar si tiene productos
        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();
        $stmt = $conn->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            header('Location: ' . BASE_URL . '/categoriaadmin/index?error=tiene_productos&count=' . $count);
            exit;
        }

        $conn->exec("DELETE FROM categorias WHERE id = $id");
        header('Location: ' . BASE_URL . '/categoriaadmin/index?msg=eliminado');
        exit;
    }
}