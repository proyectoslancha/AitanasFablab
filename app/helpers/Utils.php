<?php
// app/helpers/Utils.php

class Utils {
    
    private static $modulesCache = null;

    public static function isModuleActive($moduleName) {
        if (self::$modulesCache === null) {
            $db = new \Database();
            $conn = $db->getConnection();
            self::$modulesCache = [];
            $res = $conn->query("SELECT nombre, valor FROM configuracion WHERE nombre LIKE 'module_%'");
            if ($res) {
                while($row = $res->fetch(PDO::FETCH_ASSOC)){
                    self::$modulesCache[$row['nombre']] = $row['valor'];
                }
            }
        }
        return isset(self::$modulesCache[$moduleName]) && self::$modulesCache[$moduleName] == '1';
    }
    public static function deleteSession($name){
        if(isset($_SESSION[$name])){
            $_SESSION[$name] = null;
            unset($_SESSION[$name]);
        }
        return $name;
    }

    public static function csrfField() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    }

    public static function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            header('HTTP/1.1 403 Forbidden');
            die('Error 403: Token CSRF Inválido. Por motivos de seguridad, por favor regrese e intente nuevamente.');
        }
    }

    public static function isAdmin(){
        // Adapted for Tienda Moda session structure
        if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 'admin'){
            return true;
        } else {
            // Redirect to Admin Login if trying to access admin area
            // header("Location:".BASE_URL."/auth/index"); 
            return false;
        }
    }

    public static function showCategorias(){
        // Ensure path logic works depending on where this is called.
        // Usually called from Views (which are included by Controllers).
        // Controllers are in app/controllers, Views are in app/views/store...
        // Use absolute path relative to __DIR__ to be safe.
        // El Autoloader global se encargará de importar StoreCategory mágicamente.
        
        $categoria = new StoreCategory();
        $categorias = $categoria->getAll();
        return $categorias;
    }

    public static function showImage($nombre_archivo){
        // Manejo de nulos y vacíos
        if (empty($nombre_archivo)) {
            return BASE_URL . '/assets/img/logo/logo.png';
        }

        // Si es una URL completa (Cloudinary o externo), retornarla directamente
        if (strpos((string)$nombre_archivo, 'http') === 0) {
            return $nombre_archivo;
        }

        // Physical path check
        $ruta_fisica_rel = '/../../public/assets/store/img/' . $nombre_archivo;
        $ruta_total = __DIR__ . $ruta_fisica_rel;
        
        // URL path
        $ruta_url = 'public/assets/store/img/' . $nombre_archivo;
        
        if(file_exists($ruta_total)){
            return BASE_URL . '/' . $ruta_url;
        } else {
            return BASE_URL . '/assets/img/logo/logo.png';
        }
    }

    public static function statsCarrito(){
        $stats = array(
            'count' => 0,
            'total' => 0,
            'descuento' => 0,
            'total_con_descuento' => 0
        );
        
        if(isset($_SESSION['carrito'])){
            $stats['count'] = count($_SESSION['carrito']);
            
            foreach($_SESSION['carrito'] as $producto){
                $stats['total'] += $producto['precio'] * $producto['unidades'];
            }

            $stats['total_con_descuento'] = $stats['total'];
            
            if(isset($_SESSION['cupon'])){
                $porcentaje = $_SESSION['cupon']['porcentaje'];
                $dinero_descontado = ($stats['total'] * $porcentaje) / 100;
                
                $stats['descuento'] = $dinero_descontado;
                $stats['total_con_descuento'] = $stats['total'] - $dinero_descontado;
            }
        }
        
        return $stats;
    }

    public static function getMonedaSymbol(){
        if(!isset($_SESSION['moneda_simbolo'])){
            // El Autoloader global se encargará de importar StoreConfig mágicamente.
            $conf = new StoreConfig();
            $_SESSION['moneda_simbolo'] = $conf->getMoneda();
        }
        return $_SESSION['moneda_simbolo'];
    }

    public static function formatPrice($amount){
        $amount = (float) $amount; // Force float conversion
        $simbolo = self::getMonedaSymbol();
        return $simbolo . " " . number_format($amount, 2);
    }
}
