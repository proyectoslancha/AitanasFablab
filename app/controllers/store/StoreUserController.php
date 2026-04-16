<?php
// app/controllers/StoreUserController.php


class StoreUserController {
    
    public function index(){
        header("Location:".base_url);
    }

    public function registro(){
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'usuario/registro.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function save(){
        if(isset($_POST)){
            // Phase 1 — Zero-friction registration: only email + password required
            $email    = isset($_POST['email'])    ? trim($_POST['email'])    : false;
            $password = isset($_POST['password']) ? $_POST['password']       : false;
            // nombre/apellidos optional — kept for backward compat if submitted via other forms
            $nombre    = isset($_POST['nombre'])    && !empty($_POST['nombre'])    ? $_POST['nombre']    : false;
            $apellidos = isset($_POST['apellidos']) && !empty($_POST['apellidos']) ? $_POST['apellidos'] : false;

            if($email && $password){
                // Derive a display name from the email prefix if no name provided
                if(!$nombre) {
                    $nombre = ucfirst(explode('@', $email)[0]);
                }

                $usuario = new StoreUser();
                $usuario->setNombre($nombre);
                if($apellidos) $usuario->setApellidos($apellidos);
                $usuario->setEmail($email);

                $password_segura = password_hash($password, PASSWORD_DEFAULT);
                $usuario->setPassword($password_segura);

                $save = $usuario->save();

                if($save){
                    $_SESSION['register'] = "complete";
                }else{
                    $_SESSION['register'] = "failed";
                }
            }else{
                $_SESSION['register'] = "failed";
            }
        }else{
            $_SESSION['register'] = "failed";
        }
        header("Location:".base_url.'storeuser/registro');
    }

    public function login(){
        require_once VIEWS_PATH . 'layout/header.php';
        require_once VIEWS_PATH . 'usuario/login.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function identificar(){
        if(isset($_POST)){
            $usuario = new StoreUser();
            $identity = $usuario->login($_POST['email'], $_POST['password']);
            
            if($identity && is_object($identity)){
                session_regenerate_id(true);
                $_SESSION['identity'] = $identity;
                $_SESSION['user_id']     = $identity->id;
                $_SESSION['user_nombre'] = $identity->nombre;
                $_SESSION['user_rol']    = $identity->rol;
                $_SESSION['admin'] = ($identity->rol === 'admin') ? true : null;
                
                if(isset($_SESSION['temp_review'])){
                    $pro_id = $_SESSION['temp_review']['producto_id'];
                    header("Location:".base_url."storeproduct/ver?id=".$pro_id);
                } else {
                    // Redirect to referer or home
                    $referer = $_SERVER['HTTP_REFERER'] ?? base_url;
                    header("Location: $referer");
                }
            }else{
                $_SESSION['error_login'] = 'Credenciales incorrectas. Verifica tu correo y contraseña.';
                // Go back to where the modal was open
                $referer = $_SERVER['HTTP_REFERER'] ?? (base_url.'storeuser/login');
                header("Location: $referer");
            }
        } else {
            header("Location:".base_url);
        }
    }

    /**
     * Google OAuth Handler — Phase 1 Social Login
     * Receives a signed JWT credential from Google Identity Services,
     * decodes it, finds or creates the user, and starts a session.
     */
    public function oauth_google() {
        $credential = $_POST['credential'] ?? null;
        if(!$credential) {
            header("Location:".base_url);
            return;
        }

        // Verify via Google tokeninfo endpoint securely
        $verify_url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $credential;
        $response = @file_get_contents($verify_url);
        $payload = $response ? json_decode($response, true) : null;

        if (!$payload || isset($payload['error'])) {
            header("Location:".base_url);
            return;
        }

        $email    = $payload['email']    ?? null;
        $nombre   = $payload['given_name']  ?? ($payload['name'] ?? 'Usuario');
        $apellido = $payload['family_name'] ?? '';
        $imagen   = $payload['picture']  ?? '';

        if(!$email) {
            header("Location:".base_url);
            return;
        }

        $usuarioModel = new StoreUser();
        // Try to find existing user by email
        $usuarioModel->setEmail($email);
        $existing = $usuarioModel->getByEmail($email);

        if(!$existing) {
            // Create new account
            $usuarioModel->setNombre($nombre);
            $usuarioModel->setApellidos($apellido);
            $usuarioModel->setPassword(password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
            $usuarioModel->setImagen($imagen);
            $usuarioModel->save();
            $existing = $usuarioModel->getByEmail($email);
        }

        if($existing) {
            session_regenerate_id(true);
            $_SESSION['identity']    = $existing;
            $_SESSION['user_id']     = $existing->id;
            $_SESSION['user_nombre'] = $existing->nombre;
            $_SESSION['user_rol']    = $existing->rol;
            $_SESSION['admin'] = ($existing->rol === 'admin') ? true : null;
        }

        header("Location:".base_url);
    }

    /**
     * Facebook OAuth Handler — receives accessToken + userID from JS SDK
     */
    public function oauth_facebook() {
        $accessToken = $_POST['accessToken'] ?? null;
        $userID      = $_POST['userID']      ?? null;

        if(!$accessToken || !$userID) {
            header("Location:".base_url);
            return;
        }

        // Call Facebook Graph API to get user info
        $graph_url = "https://graph.facebook.com/$userID?fields=id,name,first_name,last_name,email,picture&access_token=$accessToken";
        $response  = @file_get_contents($graph_url);
        $fb_user   = $response ? json_decode($response, true) : null;

        if(!$fb_user || !isset($fb_user['email'])) {
            header("Location:".base_url);
            return;
        }

        $email    = $fb_user['email'];
        $nombre   = $fb_user['first_name'] ?? ($fb_user['name'] ?? 'Usuario');
        $apellido = $fb_user['last_name']  ?? '';
        $imagen   = $fb_user['picture']['data']['url'] ?? '';

        $usuarioModel = new StoreUser();
        $existing = $usuarioModel->getByEmail($email);

        if(!$existing) {
            $usuarioModel->setNombre($nombre);
            $usuarioModel->setApellidos($apellido);
            $usuarioModel->setEmail($email);
            $usuarioModel->setPassword(password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
            $usuarioModel->setImagen($imagen);
            $usuarioModel->save();
            $existing = $usuarioModel->getByEmail($email);
        }

        if($existing) {
            session_regenerate_id(true);
            $_SESSION['identity']    = $existing;
            $_SESSION['user_id']     = $existing->id;
            $_SESSION['user_nombre'] = $existing->nombre;
            $_SESSION['user_rol']    = $existing->rol;
            $_SESSION['admin'] = ($existing->rol === 'admin') ? true : null;
        }

        header("Location:".base_url);
    }

    /**
     * Muestra la página "Olvidé mi contraseña"
     */
    public function olvide(){
        require_once VIEWS_PATH . 'layout/_auth_header.php';
        require_once VIEWS_PATH . 'usuario/olvide.php';
        require_once VIEWS_PATH . 'layout/_auth_footer.php';
    }

    /**
     * Procesa el formulario de recuperación: genera código de 6 dígitos y envía email via SendGrid
     */
    public function send_reset(){
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header("Location:".base_url.'storeuser/olvide');
            return;
        }

        $email = isset($_POST['email']) ? trim($_POST['email']) : '';

        if(empty($email)){
            $_SESSION['reset_status'] = 'failed';
            header("Location:".base_url.'storeuser/olvide');
            return;
        }

        $usuario = new StoreUser();
        $existing = $usuario->getByEmail($email);

        if(!$existing){
            $_SESSION['reset_status'] = 'failed';
            header("Location:".base_url.'storeuser/olvide');
            return;
        }

        // Generar código de 6 dígitos aleatorio
        $codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $usuario->setEmail($email);
        $usuario->setTokenReset($codigo);
        $usuario->saveToken();

        // Obtener nombre de la empresa para el email
        $conf          = new StoreConfig();
        $empresa       = $conf->getAll();
        $nombreEmpresa = $empresa->nombre_empresa ?? 'Aitanas Fablab';

        // Enviar email via SendGrid (con fallback a mail() si no hay API key)
        $sg      = new SendGridService();
        $asunto  = "Tu código de verificación — {$nombreEmpresa}";
        $html    = SendGridService::buildPasswordResetEmail($existing->nombre, $codigo, $nombreEmpresa);
        $texto   = "Hola {$existing->nombre},\n\nTu código de verificación es: {$codigo}\n\nExpira en 15 minutos.\n\n— {$nombreEmpresa}";

        $sg->send($email, $existing->nombre, $asunto, $html, $texto);

        // Guardar estado en sesión
        $_SESSION['reset_status']       = 'code_sent';
        $_SESSION['reset_email']        = $email;
        $_SESSION['reset_code_preview'] = $codigo; // Visible solo en dev (sin API key)

        header("Location:".base_url.'storeuser/olvide');
    }

    /**
     * Muestra el formulario de verificación de código + nueva contraseña
     */
    public function restablecer(){
        // Si viene directamente sin código enviado previamente, redirigir
        if(!isset($_SESSION['reset_email'])){
            header("Location:".base_url.'storeuser/olvide');
            return;
        }

        require_once VIEWS_PATH . 'layout/_auth_header.php';
        require_once VIEWS_PATH . 'usuario/restablecer.php';
        require_once VIEWS_PATH . 'layout/_auth_footer.php';
    }

    /**
     * Guarda la nueva contraseña verificando el código de 6 dígitos
     */
    public function save_new_password(){
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header("Location:".base_url);
            return;
        }

        $codigo   = isset($_POST['codigo'])   ? trim($_POST['codigo'])   : '';
        $password = isset($_POST['password']) ? $_POST['password']       : '';
        $email    = $_SESSION['reset_email']  ?? '';

        if(empty($codigo) || strlen($password) < 6 || empty($email)){
            $_SESSION['reset_error'] = 'Completa todos los campos correctamente.';
            header("Location:".base_url.'storeuser/restablecer');
            return;
        }

        $usuario = new StoreUser();
        $usuario->setTokenReset($codigo);
        $user = $usuario->getByToken();

        // Verificar que el código corresponde al email correcto
        if(!$user || $user->email !== $email){
            $_SESSION['reset_error'] = 'El código ingresado es incorrecto. Verifica e intenta de nuevo.';
            header("Location:".base_url.'storeuser/restablecer');
            return;
        }

        $password_segura = password_hash($password, PASSWORD_DEFAULT);
        $usuario->setPassword($password_segura);
        $usuario->updatePasswordByToken();

        // Limpiar sesión de reset
        unset($_SESSION['reset_email'], $_SESSION['reset_code_preview'], $_SESSION['reset_error']);

        $_SESSION['reset_complete'] = true;
        header("Location:".base_url.'storeuser/login');
    }

    public function logout(){
        if(isset($_SESSION['identity'])){
            unset($_SESSION['identity']);
        }
        if(isset($_SESSION['admin'])){
            unset($_SESSION['admin']);
        }
        if(isset($_SESSION['user_id'])){
            unset($_SESSION['user_id']);
            unset($_SESSION['user_nombre']);
            unset($_SESSION['user_rol']);
        }
        session_destroy();
        header("Location:".base_url);
    }

    public function mis_datos(){
        if(isset($_SESSION['identity'])){
            require_once VIEWS_PATH . 'layout/header.php';
            require_once VIEWS_PATH . 'usuario/mis_datos.php';
            require_once VIEWS_PATH . 'layout/footer.php';
        } else {
            header("Location:".base_url);
        }
    }

    public function save_changes(){
        if(isset($_SESSION['identity'])){
            $usuario_id = $_SESSION['identity']->id;
            $nombre    = isset($_POST['nombre'])    ? $_POST['nombre']    : false;
            $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : false;
            $email     = isset($_POST['email'])     ? $_POST['email']     : false;
            $password  = isset($_POST['password'])  ? $_POST['password']  : false;
            $telefono  = isset($_POST['telefono'])  ? trim($_POST['telefono'])  : null;

            if($nombre && $email){
                $usuario = new StoreUser();
                $usuario->setId($usuario_id);
                $usuario->setNombre($nombre);
                $usuario->setApellidos($apellidos);
                $usuario->setEmail($email);

                if(!empty($password)){
                    $password_segura = password_hash($password, PASSWORD_DEFAULT);
                    $usuario->setPassword($password_segura);
                }

                // Upload Image via Cloudinary
                if(isset($_FILES['imagen']) && !empty($_FILES['imagen']['name'])){
                    $cloudinary = new CloudinaryService();
                    
                    $file_tmp = $_FILES['imagen']['tmp_name'];
                    $uploadedUrl = $cloudinary->uploadImage($file_tmp);
                    
                    if($uploadedUrl){
                        $usuario->setImagen($uploadedUrl);
                        // Update session immediately for preview
                        $_SESSION['identity']->imagen = $uploadedUrl;
                    }
                }

                $save = $usuario->update();

                if($save){
                    $_SESSION['user_update'] = "complete";
                    
                    // Save telefono if provided
                    if(!empty($telefono)){
                        $addr = new StoreAddress();
                        $addr->updateUserPhone($usuario_id, $telefono);
                        $_SESSION['identity']->telefono = $telefono;
                    }
                    
                    // Refresh session data from DB to ensure consistency
                    $usuario->setId($usuario_id);
                    $identity = $usuario->getOne($usuario_id);
                    $_SESSION['identity'] = $identity;
                    $_SESSION['user_nombre'] = $identity->nombre;
                }else{
                    $_SESSION['user_update'] = "failed";
                }
            }else{
                $_SESSION['user_update'] = "failed";
            }
        }
        header("Location:".base_url.'storeuser/mis_datos');
    }
}