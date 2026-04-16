<?php
require_once '../app/core/Database.php';
$db = new Database();
$conn = $db->getConnection();
$stmt = $conn->query("SELECT COUNT(*) FROM producto_variantes v JOIN productos p ON v.producto_id = p.id WHERE v.stock <= 5 AND p.activo = 1");
$stock_bajo = $stmt->fetchColumn();

// Mensajes sin leer (bandeja admin)
$stmtMsg = $conn->query("SELECT COUNT(*) FROM mensajes WHERE estado = 'no_leido' AND sender_type = 'user'");
$mensajes_sin_leer = $stmtMsg->fetchColumn();

// Determinar el contexto del menú (CMS vs E-Commerce vs Config)
$current_uri = $_SERVER['REQUEST_URI'] ?? '';

$is_config_mode = strpos($current_uri, '/modulos') !== false;
$is_web_mode = false;
$is_ecommerce_mode = false;

if ($is_config_mode) {
    $_SESSION['last_admin_mode'] = 'config';
} else {
    // Si estamos en el perfil, intentamos mantener el modo anterior guardado en sesión, o por defecto falso (E-Commerce)
    if (strpos($current_uri, '/perfil') !== false) {
        $is_web_mode = isset($_SESSION['last_admin_mode']) && $_SESSION['last_admin_mode'] === 'web';
    } else {
        $is_web_mode = preg_match('#/(web(cms|galeria|articulo|proyecto|servicio|slider|faq|config)|mensaje)#i', $current_uri) && strpos($current_uri, 'storemensaje') === false;
        $_SESSION['last_admin_mode'] = $is_web_mode ? 'web' : 'ecommerce';
    }
}
$is_ecommerce_mode = !$is_web_mode && !$is_config_mode;
?>

<div class="offcanvas offcanvas-start corporate-sidebar text-white d-lg-none" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    <div class="offcanvas-header border-bottom border-light border-opacity-10 justify-content-between">
        <a href="<?=BASE_URL?>/" class="text-white text-decoration-none">
            <h5 class="offcanvas-title fw-bold text-uppercase tracking-wider" id="sidebarMenuLabel"><span class="text-primary">Aitanas</span> Fablab</h5>
        </a>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3">
        <!-- Module Switcher (Mobile) -->
        <div class="dropdown mb-4">
            <button class="btn btn-outline-light w-100 dropdown-toggle text-start d-flex justify-content-between align-items-center shadow-sm px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-color: rgba(255,255,255,0.15); background: rgba(0,0,0,0.25);">
                <?php if ($is_config_mode): ?>
                    <span class="text-truncate pe-2"><i class="bi bi-gear-fill me-2 text-warning"></i> Config. Global</span>
                <?php elseif ($is_web_mode): ?>
                    <span class="text-truncate pe-2"><i class="bi bi-globe me-2" style="color: #00D2FF;"></i> Portal Web</span>
                <?php else: ?>
                    <span class="text-truncate pe-2"><i class="bi bi-shop me-2 text-primary"></i> E-Commerce</span>
                <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-dark w-100 shadow border-light border-opacity-10 mt-1">
                <?php if(Utils::isModuleActive('module_ecommerce')): ?>
                <li><a class="dropdown-item py-2 <?= $is_ecommerce_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/producto/index"><i class="bi bi-shop me-2"></i> E-Commerce & Retail</a></li>
                <?php endif; ?>
                <?php if(Utils::isModuleActive('module_webcms')): ?>
                <li><a class="dropdown-item py-2 <?= $is_web_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/webcms/index"><i class="bi bi-globe me-2"></i> Portal Web (CMS)</a></li>
                <?php endif; ?>
                <li><hr class="dropdown-divider my-1 border-light border-opacity-10"></li>
                <li><a class="dropdown-item py-2 <?= $is_config_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/modulos/index"><i class="bi bi-gear-fill me-2 text-warning"></i> Ajustes de Módulos</a></li>
            </ul>
        </div>
    
        <?php 
        if ($is_config_mode) {
            include 'menu_modulos.php';
        } elseif ($is_web_mode) {
            include 'menu_web.php'; 
        } else {
            include 'menu_items.php'; 
        }
        ?> 
    </div>
</div>

<div class="d-none d-lg-flex flex-column flex-shrink-0 p-3 text-white corporate-sidebar" 
     style="width: 260px; height: 100vh; position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 1000;">
    
    <a href="<?=BASE_URL?>/" class="d-flex align-items-center mb-4 me-md-auto text-white text-decoration-none">
        <?php
        // Cargar logo dinámico desde la base de datos
        if (!isset($sidebar_logo_loaded)) {
            $sidebar_logo_loaded = true;
            try {
                $sidebar_empresa = (new Empresa())->obtener();
                $sidebar_logo = $sidebar_empresa['logo'] ?? '';
            } catch (Exception $e) {
                $sidebar_logo = '';
            }
        }
        if (!empty($sidebar_logo)):
            $sidebar_logo_src = (strpos($sidebar_logo, 'http') === 0) ? $sidebar_logo : base_url . 'assets/img/logo/' . $sidebar_logo;
        ?>
            <img src="<?= htmlspecialchars($sidebar_logo_src) ?>" alt="Logo" class="me-2 bg-white rounded p-1" style="height: 38px; width: auto; max-width: 120px; object-fit: contain;">
        <?php else: ?>
            <i class="bi bi-hexagon-fill me-2 fs-4 text-primary"></i>
        <?php endif; ?>
        <span class="fs-5 fw-bold text-uppercase tracking-wider"><span class="text-primary">Aitanas</span> Lab</span>
    </a>
    
    <!-- Module Switcher (Desktop) -->
    <div class="dropdown mb-4">
        <button class="btn btn-outline-light w-100 dropdown-toggle text-start d-flex justify-content-between align-items-center shadow-sm px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-color: rgba(255,255,255,0.15); background: rgba(0,0,0,0.25);">
            <?php if ($is_config_mode): ?>
                <span class="text-truncate pe-2"><i class="bi bi-gear-fill me-2 text-warning"></i> Config. Global</span>
            <?php elseif ($is_web_mode): ?>
                <span class="text-truncate pe-2"><i class="bi bi-globe me-2" style="color: #00D2FF;"></i> Portal Web</span>
            <?php else: ?>
                <span class="text-truncate pe-2"><i class="bi bi-shop me-2 text-primary"></i> E-Commerce</span>
            <?php endif; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-dark w-100 shadow border-light border-opacity-10 mt-1">
            <?php if(Utils::isModuleActive('module_ecommerce')): ?>
            <li><a class="dropdown-item py-2 <?= $is_ecommerce_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/producto/index"><i class="bi bi-shop me-2"></i> E-Commerce & Retail</a></li>
            <?php endif; ?>
            <?php if(Utils::isModuleActive('module_webcms')): ?>
            <li><a class="dropdown-item py-2 <?= $is_web_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/webcms/index"><i class="bi bi-globe me-2"></i> Portal Web (CMS)</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider my-1 border-light border-opacity-10"></li>
            <li><a class="dropdown-item py-2 <?= $is_config_mode ? 'active' : '' ?>" href="<?= BASE_URL ?>/modulos/index"><i class="bi bi-gear-fill me-2 text-warning"></i> Ajustes de Módulos</a></li>
        </ul>
    </div>
    
    <?php 
    if ($is_config_mode) {
        include 'menu_modulos.php';
    } elseif ($is_web_mode) {
        include 'menu_web.php'; 
    } else {
        include 'menu_items.php'; 
    }
    ?>

</div>