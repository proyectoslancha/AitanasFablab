<?php
// app/controllers/StoreCategoryController.php


class StoreCategoryController {
    
    // VER: Productos por categoría (Público)
    public function ver(){
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            
            // Conseguir la categoría
            $categoriaModel = new StoreCategory();
            $categoriaModel->setId($id);
            $categoria = $categoriaModel->getOne();
            
            // Conseguir los productos
            $producto = new StoreProduct();
            $producto->setCategoria_id($id);
            $productos = $producto->getAllCategory();
        }
        
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'categoria/ver.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }
}