<?php
// app/controllers/StoreProductController.php

// require_once '../app/helpers/StoreUtils.php'; // TODO: Migrate StoreUtils

class StoreProductController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }

    
    public function index(){
        $producto = new StoreProduct();
        $ofertas = $producto->getOfertas(3);
        
        $min_price = isset($_GET['min_price']) && $_GET['min_price'] != '' ? (float)$_GET['min_price'] : null;
        $max_price = isset($_GET['max_price']) && $_GET['max_price'] != '' ? (float)$_GET['max_price'] : null;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'new'; 
        $categoria_id = isset($_GET['categoria']) && $_GET['categoria'] != '' ? (int)$_GET['categoria'] : null;
        
        $limit = 6; 
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;
        
        $total_products = $producto->getCount($min_price, $max_price, $categoria_id);
        $total_pages = ceil($total_products / $limit);
        
        $productos = $producto->getPaginated($limit, $offset, $min_price, $max_price, $sort, $categoria_id);
        
        // Get Favorites IDs for UI
        $favoritos_ids = [];
        if(isset($_SESSION['identity'])){
            $fav = new StoreFavorite();
            $fav->setCliente_id($_SESSION['identity']->id);
            $favoritos_ids = $fav->getAllIdsByUser();
        }
        
        // Render View with Layout
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'producto/destacados.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function ver(){
        if(isset($_GET['id'])){
            $id = (int)$_GET['id'];
            $producto = new StoreProduct();
            $producto->setId($id);
            $pro = $producto->getOne();
            
            if(is_object($pro)){
                $producto->setCategoria_id($pro->categoria_id);
                // Set base price for usage in view if needed
                $producto->setPrecio($pro->precio_venta);
                
                $relacionados = $producto->getAllCategory();
                
                $valoracion = new StoreReview();
                $valoracion->setProducto_id($id);
                $opiniones = $valoracion->getByProducto();
                $stats_valoracion = $valoracion->getMedia();

                $stocks_tallas = $producto->getStocksTallas();
                $galeria = $producto->getImages();

                if(!isset($_SESSION['historial'])) $_SESSION['historial'] = [];
                $key = array_search($id, $_SESSION['historial']);
                if($key !== false) unset($_SESSION['historial'][$key]);
                array_unshift($_SESSION['historial'], $id);
                $_SESSION['historial'] = array_slice($_SESSION['historial'], 0, 5);
                $historial_ids = array_diff($_SESSION['historial'], [$id]);
                $productos_historial = !empty($historial_ids) ? $producto->getByIds($historial_ids) : null;
                
                require_once VIEWS_PATH . 'layout/header.php';
                require_once VIEWS_PATH . 'producto/ver.php';
                require_once VIEWS_PATH . 'layout/footer.php';
            } else {
                header('Location:'.BASE_URL);    
            }
        }else{
            header('Location:'.BASE_URL);
        }
    }

    public function buscar(){
        if(isset($_POST['busqueda'])){
            $busqueda = $_POST['busqueda'];
            $producto = new StoreProduct();
            $productos = $producto->busqueda($busqueda);
            
            require_once VIEWS_PATH . 'layout/header.php';
            require_once VIEWS_PATH . 'producto/busqueda.php';
            require_once VIEWS_PATH . 'layout/footer.php';
        }else{
            header('Location:'.BASE_URL);
        }
    }
}