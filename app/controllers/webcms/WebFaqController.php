<?php
// app/controllers/WebFaqController.php

class WebFaqController {

    public function __construct() {
        if (!Utils::isModuleActive('module_webcms') || !Utils::isModuleActive('module_web_faq')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header('Location: ' . BASE_URL . '/producto/index');
            exit;
        }
    }

    public function index() {
        $faqModel = new WebFaq();
        $faqs = [];
        $result = $faqModel->getAll();
        if ($result) {
            while ($row = $result->fetch_object()) {
                $faqs[] = $row;
            }
        }
        $msg = isset($_GET['msg']) ? $_GET['msg'] : '';
        $page_title = "Preguntas Frecuentes (FAQs)";
        require_once '../app/views/webcms/faqs/index.php';
    }

    public function crear() {
        $faq = null;
        $page_title = "Nueva FAQ";
        require_once '../app/views/webcms/faqs/crear.php';
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $faqModel = new WebFaq();
        $faq = $faqModel->getById($id)->fetch_object();
        if (!$faq) {
            header('Location: ' . BASE_URL . '/webfaq/index');
            exit;
        }
        $page_title = "Editar FAQ";
        require_once '../app/views/webcms/faqs/crear.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/webfaq/index');
            return;
        }

        $faqModel = new WebFaq();
        $data = [
            'pregunta'  => $_POST['pregunta'] ?? '',
            'respuesta' => $_POST['respuesta'] ?? '',
            'orden'     => $_POST['orden'] ?? 0,
            'activo'    => isset($_POST['activo']) ? 1 : 0,
        ];

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            $faqModel->update($id, $data);
        } else {
            $faqModel->create($data);
        }

        header('Location: ' . BASE_URL . '/webfaq/index?msg=saved');
    }

    public function eliminar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $faqModel = new WebFaq();
            $faqModel->delete($id);
        }
        header('Location: ' . BASE_URL . '/webfaq/index?msg=deleted');
    }
}