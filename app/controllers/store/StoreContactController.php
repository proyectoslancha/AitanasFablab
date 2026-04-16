<?php
// app/controllers/StoreContactController.php

class StoreContactController {
    
    public function index(){
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'contacto/index.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function enviar(){
        if(isset($_POST)){
            $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : false;
            $email = isset($_POST['email']) ? $_POST['email'] : false;
            $asunto = isset($_POST['asunto']) ? $_POST['asunto'] : false;
            $mensaje_texto = isset($_POST['mensaje']) ? $_POST['mensaje'] : false;
            
            if($nombre && $email && $asunto && $mensaje_texto){
                $mensaje = new StoreMessage();
                $mensaje->setNombre($nombre);
                $mensaje->setEmail($email);
                $mensaje->setAsunto($asunto);
                $mensaje->setMensaje($mensaje_texto);
                
                // Link to user if logged in
                if(isset($_SESSION['identity'])){
                    $mensaje->setUserId($_SESSION['identity']->id);
                    $mensaje->setSenderType('user');
                }
                
                $save = $mensaje->save();
                
                if($save){
                    $_SESSION['contacto'] = "complete";
                }else{
                    $_SESSION['contacto'] = "failed";
                }
            }else{
                $_SESSION['contacto'] = "failed";
            }
        }
        header("Location:".base_url."storecontact/index");
    }

    // Admin/Staff methods could be added here or in Backend MessageController
}