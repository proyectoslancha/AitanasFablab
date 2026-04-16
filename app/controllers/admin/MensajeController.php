<?php
// app/controllers/MensajeController.php

class MensajeController {
    
    // Main View
    public function index(){
        Utils::isAdmin();
        $page_title = "Mensajería B2B - Admin";
        // Envolvemos la vista de mensajería con la plantilla del Web CMS (barra lateral oscura)
        require_once '../app/views/admin/layout/admin_header.php';
        require_once VIEWS_PATH . 'mensaje/gestion.php';
        require_once '../app/views/admin/layout/admin_footer.php';
    }
    
    // API: Get Messages
    public function apiGetMessages(){
        Utils::isAdmin();
        header('Content-Type: application/json');
        
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'inbox';
        $query = isset($_GET['q']) ? $_GET['q'] : '';
        
        $messageModel = new StoreMessage();
        $messages = [];
        
        if(!empty($query)){
            $result = $messageModel->search($query);
        } elseif($filter == 'starred'){
            $result = $messageModel->getStarred();
        } elseif($filter == 'trash'){
            $result = $messageModel->getTrash();
        } else {
            $result = $messageModel->getInbox();
        }
        
        while($msg = $result->fetch_object()){
            // Get thread count if it's a parent
            $msg->replies = 0;
            // This is n+1 but okay for small scale. Better to join.
            // For now, let's keep it simple.
            $messages[] = $msg;
        }
        
        echo json_encode($messages);
    }

    public function apiGetThread(){
        Utils::isAdmin();
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        
        $messageModel = new StoreMessage();
        $result = $messageModel->getThread($id);
        
        $messages = [];
        if($result){
            while($msg = $result->fetch_object()){
                 $messages[] = $msg;
            }
        }
        echo json_encode($messages);
    }
    
    public function apiGetUsers(){
        Utils::isAdmin();
        header('Content-Type: application/json');
        
        $db = new DBAdapter((new Database())->getConnection());
        
        // Fetch all active users, or at least users we can message
        $sql = "SELECT id, nombre, apellidos, email FROM usuarios WHERE rol = 'user' AND activo = 1 ORDER BY nombre ASC";
        $result = $db->query($sql);
        
        $users = [];
        if($result){
            while($u = $result->fetch_object()){
                 $users[] = $u;
            }
        }
        echo json_encode($users);
    }
    
    // API: Actions
    public function apiAction(){
        Utils::isAdmin();
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        $action = isset($data['action']) ? $data['action'] : '';
        $id = isset($data['id']) ? $data['id'] : 0;
        
        $messageModel = new StoreMessage();
        $messageModel->setId($id);
        $success = false;
        
        switch($action){
            case 'compose':
                $userId = isset($data['userId']) ? $data['userId'] : 0;
                $subject = isset($data['subject']) ? $data['subject'] : '';
                $body = isset($data['body']) ? $data['body'] : '';
                
                if($userId && $subject && $body){
                    // Find user details to populate fields correctly
                    $userModel = new StoreUser();
                    $user = $userModel->getOne($userId);
                    
                    if($user){
                        $msg = new StoreMessage();
                        $msg->setUserId($userId);
                        // Make the user the "sender" in terms of name/email for records,
                        // BUT set sender_type to 'admin' so we know who initiated it.
                        // Actually, name/email in StoreMessage is typically the *client's* details.
                        $msg->setNombre($user->nombre . ' ' . $user->apellidos);
                        $msg->setEmail($user->email);
                        $msg->setAsunto($subject);
                        $msg->setMensaje($body);
                        $msg->setSenderType('admin'); 
                        // parent_id remains NULL (new thread)
                        $success = $msg->save();
                    }
                }
                break;
            case 'toggleStar':
                $success = $messageModel->toggleStar();
                break;
            case 'delete':
                $success = $messageModel->softDelete();
                break;
            case 'restore':
                $success = $messageModel->restore();
                break;
            case 'markRead':
                $success = $messageModel->markAsRead();
                break;
            case 'toggleRead':
                $success = $messageModel->toggleReadStatus();
                break;
            case 'reply':
                $replyText = isset($data['replyText']) ? $data['replyText'] : '';
                if($replyText){
                    // Load parent to get details
                    $parent = $messageModel->getById($id);
                    if($parent && $parent->num_rows > 0){
                        $pRow = $parent->fetch_object();
                        
                        // Resolve ROOT parent (if we are replying to a reply)
                        $rootId = !empty($pRow->parent_id) ? $pRow->parent_id : $id;
                        
                        $reply = new StoreMessage();
                        $reply->setParentId($rootId);
                        $reply->setUserId($pRow->user_id); // Same user context
                        $reply->setNombre('Administrador'); // Or company name
                        $reply->setEmail($_SESSION['identity']->email); // Admin email
                        $reply->setAsunto('Re: ' . $data['subject']);
                        $reply->setMensaje($replyText);
                        $reply->setSenderType('admin');
                        $success = $reply->save();
                    }
                }
                break;
        }
        
        echo json_encode(['status' => $success ? 'success' : 'error']);
    }
}