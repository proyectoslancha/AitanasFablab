<?php
// app/controllers/StoreFavoriteController.php

class StoreFavoriteController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce') || !Utils::isModuleActive('module_eco_favoritos')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }


    public function index() {
        if (isset($_SESSION['identity'])) {
            $usuario_id = $_SESSION['identity']->id;
            
            $favorito = new StoreFavorite();
            $favorito->setCliente_id($usuario_id);
            $favoritos = $favorito->getAllByUser();
            
            require_once VIEWS_PATH . 'layout/header.php';
            require_once VIEWS_PATH . 'favorito/index.php';
            require_once VIEWS_PATH . 'layout/footer.php';
        } else {
            header('Location:' . base_url . 'storeuser/login');
        }
    }

    public function add() {
        $is_ajax = isset($_GET['ajax']) || isset($_POST['ajax']);
        
        if (isset($_SESSION['identity'])) {
            if (isset($_GET['id'])) {
                $producto_id = $_GET['id'];
                $usuario_id = $_SESSION['identity']->id;

                $favorito = new StoreFavorite();
                $favorito->setProducto_id($producto_id);
                $favorito->setCliente_id($usuario_id);

                $is_fav = $favorito->save();
                
                if($is_ajax){
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'is_fav' => $is_fav]);
                    exit;
                }

                if(isset($_SERVER['HTTP_REFERER'])){
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                } else {
                    header('Location:' . base_url);
                }
            }
        } else {
            if($is_ajax){
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'not_logged_in']);
                exit;
            }
            header('Location:' . base_url . 'storeuser/login');
        }
    }
}