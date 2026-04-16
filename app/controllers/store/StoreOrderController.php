<?php
// app/controllers/StoreOrderController.php


class StoreOrderController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }

    
    public function hacer(){
        if(!isset($_SESSION['identity'])){
            header("Location:".base_url."storeuser/login");
        }else{
            require_once VIEWS_PATH . 'layout/header.php';
            require_once VIEWS_PATH . 'pedido/hacer.php';
            require_once VIEWS_PATH . 'layout/footer.php';
        }
    }

    public function add(){
        if(isset($_SESSION['identity'])){
            $provincia = isset($_POST['provincia']) ? $_POST['provincia'] : '';
            $localidad = isset($_POST['localidad']) ? $_POST['localidad'] : '';
            $direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';
            $metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'No especificado';
            
            $stats = Utils::statsCarrito();
            $coste = $stats['total_con_descuento'];
            
            if($provincia && $localidad && $direccion){
                $pedido = new StoreOrder();
                $pedido->setCliente_id($_SESSION['identity']->id);
                // Concat address for single field in new schema
                $full_address = $direccion . ", " . $localidad . ", " . $provincia;
                $pedido->setDireccionEnvio($full_address);
                
                $pedido->setTotal($coste);
                $pedido->setCosteEnvio( ($coste >= 200) ? 0 : 10 );
                $pedido->setMetodoPago($metodo_pago);
                
                $save = $pedido->save();
                $save_linea = $pedido->save_linea();
                
                if($save && $save_linea){
                    $_SESSION['pedido'] = "complete";
                    unset($_SESSION['carrito']);
                    unset($_SESSION['cupon']);
                    header("Location:".base_url."storeorder/confirmado");
                }else{
                    $_SESSION['pedido'] = "failed";
                    header("Location:".base_url."storeorder/hacer");
                }
            }else{
                $_SESSION['pedido'] = "failed";
                header("Location:".base_url."storeorder/hacer");
            }
        }else{
            header("Location:".base_url);
        }
    }

    public function confirmado(){
        if(isset($_SESSION['identity'])){
            $identity = $_SESSION['identity'];
            $pedido = new StoreOrder();
            $pedido->setCliente_id($identity->id);
            $pedido = $pedido->getOneByUser();
            
            $pedido_productos = new StoreOrder();
            $productos = $pedido_productos->getProductosByPedido($pedido->id);
        }
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'pedido/confirmado.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function mis_pedidos(){
        if(isset($_SESSION['identity'])){
            $usuario_id = $_SESSION['identity']->id;
            $pedido = new StoreOrder();
            $pedido->setCliente_id($usuario_id);
            $pedidos = $pedido->getAllByUser();
            
            require_once VIEWS_PATH . 'layout/header.php';
            require_once VIEWS_PATH . 'pedido/mis_pedidos.php';
            require_once VIEWS_PATH . 'layout/footer.php';
        }else{
            header("Location:".base_url."storeuser/login");
        }
    }

    public function detalle(){
        if(isset($_SESSION['identity'])){
            if(isset($_GET['id'])){
                $id = $_GET['id'];
                $pedido = new StoreOrder();
                $pedido->setId($id);
                $pedido = $pedido->getOne();
                
                // Security check: Order belongs to user?
                if($pedido->cliente_id != $_SESSION['identity']->id){
                     header("Location:".base_url."storeorder/mis_pedidos");
                     return;
                }

                $pedido_productos = new StoreOrder();
                $productos = $pedido_productos->getProductosByPedido($id);
                
                require_once VIEWS_PATH . 'layout/header.php';
                require_once VIEWS_PATH . 'pedido/detalle.php';
                require_once VIEWS_PATH . 'layout/footer.php';
            }else{
                header("Location:".base_url."storeorder/mis_pedidos");
            }
        }else{
            header("Location:".base_url."storeuser/login");
        }
    }

    public function factura(){
        if(isset($_SESSION['identity'])){
            if(isset($_GET['id'])){
                $id = $_GET['id'];
                $pedido = new StoreOrder();
                $pedido->setId($id);
                $pedido = $pedido->getOne();
                
                // Security check
                if($pedido->cliente_id != $_SESSION['identity']->id){
                     header("Location:".base_url."storeorder/mis_pedidos");
                     return;
                }

                $pedido_productos = new StoreOrder();
                $productos = $pedido_productos->getProductosByPedido($id);

                $config = new StoreConfig();
                $empresa = $config->getAll();
                
                require_once VIEWS_PATH . 'pedido/factura.php';
            }else{
                header("Location:".base_url."storeorder/mis_pedidos");
            }
        }else{
            header("Location:".base_url."storeuser/login");
        }
    }
}