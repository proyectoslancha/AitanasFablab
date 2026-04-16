<?php
// app/controllers/StoreReviewController.php

class StoreReviewController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce') || !Utils::isModuleActive('module_eco_reviews')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!Utils::isModuleActive('module_ecommerce')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }

    
    public function save(){
        if(isset($_POST['producto_id']) && isset($_POST['nota'])){
            
            if(isset($_SESSION['identity'])){
                $usuario_id = $_SESSION['identity']->id;
                $producto_id = $_POST['producto_id'];
                $nota = $_POST['nota'];
                $comentario = isset($_POST['comentario']) ? $_POST['comentario'] : '';

                $valoracion = new StoreReview();
                $valoracion->setCliente_id($usuario_id);
                $valoracion->setProducto_id($producto_id);
                $valoracion->setNota($nota);
                $valoracion->setComentario($comentario);

                $valoracion->save();
                
                // Clear draft if it exists
                if(isset($_SESSION['temp_review'])) unset($_SESSION['temp_review']);
                
                header("Location:".base_url."storeproduct/ver?id=".$producto_id);
            }else{
                // Save draft and redirect to login
                $_SESSION['temp_review'] = $_POST;
                header("Location:".base_url."storeuser/login");
            }

        }else{
            header("Location:".base_url);
        }
    }
}