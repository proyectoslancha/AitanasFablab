<?php

class CuponController {
    
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce') || !Utils::isModuleActive('module_eco_cupones')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] != 'admin') {
            header("Location:".BASE_URL."/storeuser/login");
            exit;
        }
    }

    public function gestion(){
        $cupon = new StoreCoupon();
        $cupones = $cupon->getAll();
        require_once VIEWS_PATH . 'cupon/gestion.php';
    }

    public function crear(){
        require_once VIEWS_PATH . 'cupon/crear.php';
    }

    public function save(){
        if(isset($_POST)){
            $codigo = isset($_POST['codigo']) ? $_POST['codigo'] : false;
            $porcentaje = isset($_POST['porcentaje']) ? $_POST['porcentaje'] : false;
            
            if($codigo && $porcentaje){
                $cupon = new StoreCoupon();
                $cupon->setCodigo($codigo);
                $cupon->setPorcentaje($porcentaje);
                $cupon->save();
            }
        }
        header("Location:".BASE_URL."/cupon/gestion");
    }

    public function borrar(){
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $cupon = new StoreCoupon();
            $cupon->setId($id);
            $cupon->delete();
        }
        header("Location:".BASE_URL."/cupon/gestion");
    }
}