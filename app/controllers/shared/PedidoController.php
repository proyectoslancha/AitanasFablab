<?php

class PedidoController {
    
    public function __construct() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header("Location:".BASE_URL."/storeuser/login");
            exit;
        }
    }

    public function gestion(){
        $pedido = new StoreOrder();
        $pedidos = $pedido->getAll();
        
        require_once '../app/views/admin/layout/admin_header.php';
        require_once '../app/views/admin/pedido/gestion.php';
        require_once '../app/views/admin/layout/admin_footer.php';
    }

    public function estado(){
        if(isset($_POST['pedido_id']) && isset($_POST['estado'])){
            $id = $_POST['pedido_id'];
            $estado = $_POST['estado'];
            
            $pedido = new StoreOrder();
            $pedido->setId($id);
            $pedido->setEstado($estado);
            
            if(isset($_POST['envio_courier'])) {
                $pedido->setEnvioCourier($_POST['envio_courier']);
            }
            if(isset($_POST['envio_tracking'])) {
                $pedido->setEnvioTracking($_POST['envio_tracking']);
            }
            
            $result = $pedido->edit();
            
            // Debug if update fails
            if($result !== true){
                $_SESSION['admin_message'] = "Error al actualizar la base de datos: " . $result;
                $_SESSION['admin_msg_type'] = "danger";
            } else {
                $_SESSION['admin_message'] = "Estado actualizado correctamente a: " . strtoupper($estado);
                $_SESSION['admin_msg_type'] = "success";
            }
            
            header("Location:".BASE_URL."/pedido/detalle?id=".$id);
        }else{
            header("Location:".BASE_URL);
        }
    }

    public function detalle(){
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $pedido = new StoreOrder();
            $pedido->setId($id);
            $pedido = $pedido->getOne();
            
            $pedido_productos = new StoreOrder();
            $productos = $pedido_productos->getProductosByPedido($id);
            
            require_once '../app/views/admin/layout/admin_header.php';
            require_once '../app/views/admin/pedido/detalle.php';
            require_once '../app/views/admin/layout/admin_footer.php';
        }else{
            header("Location:".BASE_URL."/pedido/gestion");
        }
    }

    public function factura(){
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $pedido = new StoreOrder();
            $pedido->setId($id);
            $pedido = $pedido->getOne();
            
            $pedido_productos = new StoreOrder();
            $productos = $pedido_productos->getProductosByPedido($id);
            
            $config = new StoreConfig();
            $empresa = $config->getAll();

            require_once '../app/views/store/pedido/factura.php';
        }else{
            header("Location:".BASE_URL."/pedido/gestion");
        }
    }
}