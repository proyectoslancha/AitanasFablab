<?php

class CategoriaController {

    public function __construct() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header("Location:" . BASE_URL . "/storeuser/login");
            exit;
        }
    }

    // Listar todas las categorías
    public function index() {
        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();
        $result = $conn->query("SELECT * FROM categorias ORDER BY id ASC");
        $lista = $result->fetchAll(PDO::FETCH_ASSOC);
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
        if (!$id) { header("Location:" . BASE_URL . "/categoria/index"); exit; }

        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();
        $stmt = $conn->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        $categoria = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$categoria) { header("Location:" . BASE_URL . "/categoria/index"); exit; }
        require_once '../app/views/admin/categorias/form.php';
    }

    // Guardar (crear o actualizar)
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location:" . BASE_URL . "/categoria/index");
            exit;
        }

        $id          = (int)($_POST['id'] ?? 0);
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $icono       = trim($_POST['icono'] ?? 'bi-grid');
        $activo      = isset($_POST['activo']) ? 1 : 0;

        if (empty($nombre)) {
            header("Location:" . BASE_URL . "/categoria/index?error=nombre_requerido");
            exit;
        }

        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();

        try {
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE categorias SET nombre=?, descripcion=?, icono=?, activo=? WHERE id=?");
                $stmt->execute([$nombre, $descripcion, $icono, $activo, $id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO categorias (nombre, descripcion, icono, activo) VALUES (?,?,?,1)");
                $stmt->execute([$nombre, $descripcion, $icono]);
            }
        } catch (PDOException $e) {
            // Si las columnas nuevas aún no existen (migración pendiente), usar solo nombre
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE categorias SET nombre=? WHERE id=?");
                $stmt->execute([$nombre, $id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
                $stmt->execute([$nombre]);
            }
        }

        header("Location:" . BASE_URL . "/categoria/index?msg=guardado");
        exit;
    }

    // Toggle activo/oculto
    public function toggleEstado() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { header("Location:" . BASE_URL . "/categoria/index"); exit; }

        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();
        $conn->exec("UPDATE categorias SET activo = NOT activo WHERE id = $id");
        header("Location:" . BASE_URL . "/categoria/index?msg=estado_cambiado");
        exit;
    }

    // Eliminar (solo si no tiene productos)
    public function borrar() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { header("Location:" . BASE_URL . "/categoria/index"); exit; }

        require_once '../app/core/Database.php';
        $conn = (new Database())->getConnection();

        // Verificar si tiene productos
        $stmt = $conn->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            header("Location:" . BASE_URL . "/categoria/index?error=tiene_productos&count=" . $count);
            exit;
        }

        $conn->exec("DELETE FROM categorias WHERE id = $id");
        header("Location:" . BASE_URL . "/categoria/index?msg=eliminado");
        exit;
    }

    // Mantener compatibilidad con ruta /categoria/save
    public function save() {
        $this->guardar();
    }
}