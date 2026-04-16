<?php
// app/controllers/StoremensajeController.php

class StoremensajeController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce') || !Utils::isModuleActive('module_eco_mensajeria')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }
    
    // Main View for User
    public function index(){
        if(!isset($_SESSION['identity'])){
             header("Location:".base_url);
             return;
        }
        $user_id = $_SESSION['identity']->id;
        
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'mensaje/mis_mensajes.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }
    
    // API: Get My Threads
    public function apiGetMyThreads(){
        if(!isset($_SESSION['identity'])){ echo json_encode([]); return; }
        $user_id = $_SESSION['identity']->id;
        header('Content-Type: application/json');
        
        $messageModel = new StoreMessage();
        $result = $messageModel->getUserThreads($user_id);
        
        $messages = [];
        while($msg = $result->fetch_object()){
             $messages[] = $msg;
        }
        echo json_encode($messages);
    }
    
    // API: Get Specific Thread
    public function apiGetThread(){
        if(!isset($_SESSION['identity'])){ echo json_encode([]); return; }
        $user_id = $_SESSION['identity']->id;
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        
        $messageModel = new StoreMessage();
        
        // Security check: Ensure thread belongs to user
        $parent = $messageModel->getById($id)->fetch_object();
        if(!$parent || $parent->user_id != $user_id){
             echo json_encode([]);
             return;
        }
        
        $result = $messageModel->getThread($id);
        $messages = [];
        while($msg = $result->fetch_object()){
             $messages[] = $msg;
        }
        echo json_encode($messages);
    }
    
    // API: Reply
    public function apiReply(){
        if(!isset($_SESSION['identity'])){ echo json_encode(['status' => 'error']); return; }
        $user_id = $_SESSION['identity']->id;
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        $parentId = isset($data['id']) ? $data['id'] : 0;
        $text = isset($data['text']) ? $data['text'] : '';
        
        if(!$parentId || !$text){
             echo json_encode(['status' => 'error']);
             return;
        }
        
        $messageModel = new StoreMessage();
        $parent = $messageModel->getById($parentId)->fetch_object();
        
        if($parent && $parent->user_id == $user_id){
             $reply = new StoreMessage();
             $reply->setParentId($parentId);
             $reply->setUserId($user_id);
             $reply->setNombre($_SESSION['identity']->nombre);
             $reply->setEmail($_SESSION['identity']->email);
             $reply->setAsunto('Re: ' . $parent->asunto);
             $reply->setMensaje($text);
             $reply->setSenderType('user');
             $save = $reply->save();
             echo json_encode(['status' => $save ? 'success' : 'error']);
        } else {
             echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        }
    }

    // Mostrar formulario para solicitar un servicio
    public function solicitar(){
        if(!isset($_SESSION['identity'])){
            header("Location:" . base_url . "storeuser/login");
            exit;
        }

        $servicio_id = (int)($_GET['servicio'] ?? 0);
        if (!$servicio_id) {
            header("Location:" . base_url . "home/servicios");
            exit;
        }

        $wsModel  = new WebServicio();
        $servicio = $wsModel->getById($servicio_id);

        if (!$servicio) {
            header("Location:" . base_url . "home/servicios");
            exit;
        }

        $empresa_data = (new Empresa())->obtener();

        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'mensaje/solicitar.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    // Procesar y guardar la solicitud como hilo de mensajería
    public function enviarSolicitud(){
        if(!isset($_SESSION['identity'])){
            header("Location:" . base_url . "storeuser/login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location:" . base_url . "home/servicios");
            exit;
        }

        $user     = $_SESSION['identity'];
        $titulo   = trim($_POST['servicio_titulo'] ?? 'Servicio');
        $desc     = trim($_POST['descripcion'] ?? '');
        $detalles = trim($_POST['detalles_tecnicos'] ?? '');
        $srv_id   = (int)($_POST['servicio_id'] ?? 0);

        if (empty($desc)) {
            header("Location:" . base_url . "home/servicios");
            exit;
        }

        // Armar el mensaje completo
        $cuerpo  = "📌 Servicio solicitado: {$titulo}\n\n";
        $cuerpo .= "📝 Descripción:\n{$desc}\n";
        if ($detalles) $cuerpo .= "\n🔧 Detalles técnicos:\n{$detalles}";

        $msg = new StoreMessage();
        $msg->setUserId($user->id);
        $msg->setNombre($user->nombre . ' ' . ($user->apellidos ?? ''));
        $msg->setEmail($user->email);
        $msg->setAsunto("Solicitud: {$titulo}");
        $msg->setMensaje($cuerpo);
        $msg->setSenderType('user');
        $msg->save();

        header("Location:" . base_url . "storemensaje/index?msg=enviado");
        exit;
    }
}