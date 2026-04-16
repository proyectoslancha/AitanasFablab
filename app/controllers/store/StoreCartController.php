<?php
// app/controllers/StoreCartController.php


class StoreCartController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }


    public function index(){
        // Phase 2 — Guest cart: allow cart view without login
        // Login is prompted only when clicking "Procesar Pago"
        if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) >= 1){
            $carrito = $_SESSION['carrito'];
        }else{
            $carrito = array();
        }
        
        // Fetch recommendations for "Seguro que te gusta" section
        $productoModel = new StoreProduct();
        $recomendados = $productoModel->getRandom(10);
        
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'carrito/index.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function add(){
        // Phase 2 — Guest cart: no login required to add to cart
        if(isset($_POST['producto_id'])){
            $producto_id = $_POST['producto_id'];
            $talla = isset($_POST['talla']) ? $_POST['talla'] : 'Única';
        } elseif(isset($_GET['id'])){
            $producto_id = $_GET['id'];
            $talla = 'Única';
        } else {
            header('Location:'.base_url);
            return;
        }

        $productoModel = new StoreProduct();
        $productoModel->setId($producto_id);
        
        $pro = $productoModel->getOne();
        if(!$pro){
            if(isset($_GET['ajax']) || isset($_POST['ajax'])){
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'Producto no encontrado']);
                exit;
            }
            header('Location:'.base_url);
            return;
        }

        $infoTalla = $productoModel->getInfoByTalla($talla);

        // precio: getOne() returns precio_venta aliased as 'precio'
        $precio_real = $pro->precio ?? $pro->precio_venta ?? 0;
        // stock: getOne() returns SUM(variantes) aliased as 'stock'. stock_total does NOT exist.
        $stock_real = ($infoTalla) ? (int)$infoTalla->stock : (int)$pro->stock;

        if(isset($_SESSION['carrito'])){
            $counter = 0;
            foreach($_SESSION['carrito'] as $indice => $elemento){
                if($elemento['id_producto'] == $producto_id && $elemento['talla'] == $talla){
                    $counter++;
                    if($elemento['unidades'] + 1 > $stock_real){
                        $_SESSION['carrito_error'] = "No hay más stock disponible.";
                    } else {
                        $_SESSION['carrito'][$indice]['unidades']++;
                    }
                }
            }
        }
        
        if(!isset($counter) || $counter == 0){
            if(is_object($pro)){
                if($stock_real > 0){
                    $_SESSION['carrito'][] = array(
                        "id_producto" => $pro->id,
                        "precio" => $precio_real,
                        "unidades" => 1,
                        "producto" => $pro,
                        "talla" => $talla
                    );
                } else {
                    $_SESSION['carrito_error'] = "Agotado.";
                }
            }
        }
        if(isset($_GET['ajax']) || isset($_POST['ajax'])){
            header('Content-Type: application/json');
            $count = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
            echo json_encode(['success' => true, 'count' => $count]);
            exit;
        }
        header("Location:".base_url."storecart/index");
    }

    public function delete(){
        if(isset($_GET['index'])){
            $index = (int)$_GET['index'];
            if(isset($_SESSION['carrito'][$index])){
                unset($_SESSION['carrito'][$index]);
                $_SESSION['carrito'] = array_values($_SESSION['carrito'] ?? []);
            }
        }
        if(isset($_GET['ajax'])){
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        header("Location:".base_url."storecart/index");
    }

    public function deleteSelected(){
        header('Content-Type: application/json');
        $indexes = isset($_POST['indexes']) ? $_POST['indexes'] : [];
        if(!is_array($indexes)) $indexes = [];
        rsort($indexes); // delete from highest index first so keys don't shift
        foreach($indexes as $idx){
            $idx = (int)$idx;
            if(isset($_SESSION['carrito'][$idx])){
                unset($_SESSION['carrito'][$idx]);
            }
        }
        $_SESSION['carrito'] = array_values($_SESSION['carrito'] ?? []);
        echo json_encode(['success' => true]);
        exit;
    }

    public function delete_all(){
        unset($_SESSION['carrito']);
        unset($_SESSION['cupon']);
        if(isset($_GET['ajax'])){
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        header("Location:".base_url."storecart/index");
    }

    public function up(){
        if(isset($_GET['index'])){
            $index = (int)$_GET['index'];
            if(isset($_SESSION['carrito'][$index])){
                $_SESSION['carrito'][$index]['unidades']++;
            }
        }
        if(isset($_GET['ajax'])){
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        header("Location:".base_url."storecart/index");
    }

    public function down(){
        if(isset($_GET['index'])){
            $index = (int)$_GET['index'];
            if(isset($_SESSION['carrito'][$index])){
                if($_SESSION['carrito'][$index]['unidades'] > 1){
                    $_SESSION['carrito'][$index]['unidades']--;
                } else {
                    unset($_SESSION['carrito'][$index]);
                    $_SESSION['carrito'] = array_values($_SESSION['carrito'] ?? []);
                }
            }
        }
        if(isset($_GET['ajax'])){
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        header("Location:".base_url."storecart/index");
    }

    public function getCartJson(){
        header('Content-Type: application/json');
        $carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];

        $items = [];
        $total = 0;

        foreach($carrito as $item){
            $precio = isset($item['precio']) ? (float)$item['precio'] : 0;
            $unidades = isset($item['unidades']) ? (int)$item['unidades'] : 1;
            $subtotal = $precio * $unidades;
            $total += $subtotal;

            $producto = $item['producto'] ?? null;
            $nombre   = is_object($producto) ? $producto->nombre  : (is_array($producto) ? ($producto['nombre'] ?? '') : '');
            $imagen   = is_object($producto) ? $producto->imagen  : (is_array($producto) ? ($producto['imagen'] ?? '') : '');

            $items[] = [
                'id_producto'      => $item['id_producto'] ?? null,
                'talla'            => $item['talla'] ?? 'Única',
                'unidades'         => $unidades,
                'precio'           => $precio,
                'precio_formatted' => 'S/ ' . number_format($precio, 2),
                'subtotal'         => $subtotal,
                'producto'         => [
                    'nombre' => $nombre,
                    'imagen' => $imagen,
                ],
            ];
        }

        echo json_encode([
            'success'         => true,
            'count'           => count($items),
            'items'           => $items,
            'total'           => $total,
            'total_formatted' => 'S/ ' . number_format($total, 2),
        ]);
        exit;
    }
}