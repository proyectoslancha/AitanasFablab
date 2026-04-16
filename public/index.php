<?php
// public/index.php

// 1. CONFIGURACIÓN DE URL DINÁMICA Y SEGURIDAD DE SESIÓN
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
if ($protocol === 'https') {
    ini_set('session.cookie_secure', 1);
}
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Generar token CSRF global si no existe en la sesión
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once '../app/helpers/Utils.php';

    // Validación CSRF Global
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Excluir webhooks o callbacks externos
        $uri = $_SERVER['REQUEST_URI'];
        $excluded = [
            '/webhook/mercadopago', 
            '/storeuser/oauth_google',
            '/storeuser/oauth_facebook'
        ]; 
        
        $is_excluded = false;
    foreach($excluded as $ex) {
        if (strpos($uri, $ex) !== false) {
            $is_excluded = true; break;
        }
    }
    
    if (!$is_excluded) {
        Utils::validateCsrf();
    }
}

$host = $_SERVER['HTTP_HOST'];
$folder = ($host === 'localhost') ? '/aitanasfablab' : '';
define('BASE_URL', $protocol . '://' . $host . $folder);

// 2. CARGA DE LIBRERÍAS DE COMPOSER (CRÍTICO: SOLUCIONA ERROR 'CLASS NOT FOUND')
require_once '../vendor/autoload.php';

// 3. REQUERIR BASE DE DATOS Y ENTORNO
require_once '../app/core/Env.php';
Env::load(__DIR__ . '/../.env');

// Trazabilidad retro-compatible para vistas que esperan constantes
if (isset($_ENV['GOOGLE_CLIENT_ID'])) define('GOOGLE_CLIENT_ID', $_ENV['GOOGLE_CLIENT_ID']);
if (isset($_ENV['GOOGLE_CLIENT_SECRET'])) define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET']);

require_once '../app/core/Database.php';

// CONSTANTES LEGACY MI_TIENDA
if(!defined('base_url')) define('base_url', BASE_URL.'/');
define('VIEWS_PATH', __DIR__ . '/../app/views/store/');

// 4. AUTOLOAD (Carga automática de clases propias — estructura por módulos)
spl_autoload_register(function ($nombre_clase) {
    // Subcarpetas de controllers por módulo
    $controller_modules = ['auth', 'store', 'admin', 'lab', 'webcms', 'shared'];
    foreach ($controller_modules as $mod) {
        $path = '../app/controllers/' . $mod . '/' . $nombre_clase . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
    // Subcarpetas de models por módulo
    $model_modules = ['store', 'admin', 'lab', 'webcms', 'shared'];
    foreach ($model_modules as $mod) {
        $path = '../app/models/' . $mod . '/' . $nombre_clase . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
    // Services (sin cambio)
    if (file_exists('../app/services/' . $nombre_clase . '.php')) {
        require_once '../app/services/' . $nombre_clase . '.php';
    }
});

// 5. SISTEMA DE RUTAS
$url = isset($_GET['url']) ? $_GET['url'] : 'Home/index';
$url = rtrim($url, '/');
$url = explode('/', $url);

// Controlador
if (isset($url[0]) && !empty($url[0])) {
    $controladorNombre = ucwords($url[0]) . 'Controller';
} else {
    $controladorNombre = 'HomeController';
}

$metodo = isset($url[1]) ? $url[1] : 'index';
$parametros = isset($url[2]) ? array_slice($url, 2) : [];


// 6. EJECUTAR CONTROLADOR
$controladorInstanciado = false;
$controller_modules = ['auth', 'store', 'admin', 'lab', 'webcms', 'shared'];

foreach ($controller_modules as $mod) {
    if (file_exists('../app/controllers/' . $mod . '/' . $controladorNombre . '.php')) {
        $controlador = new $controladorNombre();
        $controladorInstanciado = true;
        
        if (method_exists($controlador, $metodo)) {
            call_user_func_array([$controlador, $metodo], $parametros);
        } else {
            echo "Error 404: El método ($metodo) no existe en $controladorNombre.";
        }
        break; // Detener la búsqueda si ya lo encontramos
    }
}

if (!$controladorInstanciado) {
    // Si el controlador no existe, mostrar error
    echo "Error 404: El controlador ($controladorNombre) no existe en ningún módulo.";
    // Opcional: header('Location: ' . BASE_URL);
}