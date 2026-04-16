<?php
    // CARGAR CONFIGURACIÓN GLOBAL DE LA EMPRESA
    // Esto nos permite usar el nombre y logo en el menú
    $conf_header = new StoreConfig();
    $empresa_data = $conf_header->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <title><?= htmlspecialchars($empresa_data->nombre_empresa ?? 'Aitanas Fablab') ?></title>
    
    <!-- Identidad Visual en Navegador (Favicon) -->
    <link rel="icon" type="image/x-icon" href="<?= Utils::showImage($empresa_data->logo ?? '') ?>">
    <link rel="apple-touch-icon" href="<?= Utils::showImage($empresa_data->logo ?? '') ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=base_url?>assets/css/styles.css?v=<?=time()?>">
    
    <!-- Dynamic Design Engine v4.0 (The Ultimate Lab) -->
    <style>
        :root {
            /* 1. Core Branding & Identity */
            --core-primary:          <?= $empresa_data->theme_color_primary   ?? '#0A0F1C' ?>;
            --core-secondary:        <?= $empresa_data->theme_color_secondary ?? '#2563EB' ?>;
            --core-accent:           <?= $empresa_data->theme_color_accent    ?? '#00D2FF' ?>;
            --core-secondary-hover:  <?= $empresa_data->theme_color_secondary ?? '#2563EB' ?>dd;
            
            /* 2. Global Atmosphere & Surfaces */
            --bg-main:               <?= $empresa_data->theme_color_bg        ?? '#F4F7F9' ?>;
            --bg-alt:                <?= $empresa_data->theme_color_bg_alt    ?? '#FFFFFF' ?>;
            --border-color:          <?= $empresa_data->theme_color_border    ?? '#E2E8F0' ?>;
            
            /* 3. Typography Mastery */
            --text-primary:          <?= $empresa_data->theme_color_text      ?? '#1E293B' ?>;
            --text-muted:            <?= $empresa_data->theme_color_text_muted ?? '#64748B' ?>;
            --text-titles:           <?= $empresa_data->theme_color_titles    ?? '#0A0F1C' ?>;
            --text-link:             <?= $empresa_data->theme_color_link      ?? '#2563EB' ?>;
            --core-icons:            <?= $empresa_data->theme_color_icon       ?? '#2563EB' ?>;
            --selection-bg:          <?= $empresa_data->theme_color_selection ?? '#2563EB33' ?>;
            
            /* 4. Navigation & Conversion Elements */
            --theme-nav-bg:          <?= $empresa_data->theme_color_nav_bg    ?? '#FFFFFF' ?>;
            --theme-nav-text:        <?= $empresa_data->theme_color_nav_text  ?? '#1E293B' ?>;
            --theme-nav-icon:        <?= $empresa_data->theme_color_nav_icon  ?? '#1E293B' ?>;
            --theme-price:           <?= $empresa_data->theme_color_price     ?? '#2563EB' ?>;
            
            /* 5. System States & Alerts */
            --theme-success:         <?= $empresa_data->theme_color_success   ?? '#10B981' ?>;
            --theme-danger:          <?= $empresa_data->theme_color_danger    ?? '#EF4444' ?>;
            --theme-warning:         <?= $empresa_data->theme_color_warning   ?? '#F59E0B' ?>;
            
            /* 6. Independent Footer Branding */
            --footer-bg:             <?= $empresa_data->theme_color_footer_bg    ?? '#0A0F1C' ?>;
            --footer-text:           <?= $empresa_data->theme_color_footer_text  ?? '#FFFFFF' ?>;
            --footer-link:           <?= $empresa_data->theme_color_footer_link  ?? '#94A3B8' ?>;
            --footer-link-hover:     <?= $empresa_data->theme_color_footer_hover ?? '#FFFFFF' ?>;

            /* 7. Specialized UX Tokens (Calculated) */
            <?php 
                $r_level = $empresa_data->theme_radius_level ?? '2';
                $r_sm = ($r_level == '1') ? '0px' : (($r_level == '3') ? '12px' : '6px');
                $r_md = ($r_level == '1') ? '0px' : (($r_level == '3') ? '24px' : '12px');
                $r_lg = ($r_level == '1') ? '0px' : (($r_level == '3') ? '50px' : '20px');

                $s_level = $empresa_data->theme_shadow_level ?? '1';
                $s_color = ($empresa_data->theme_color_secondary ?? '#2563EB') . '15';
                $s_md = ($s_level == '0') ? 'none' : (($s_level == '2') ? '0 15px 35px rgba(0,0,0,0.15)' : '0 10px 20px '.$s_color);
                
                $scrollbar_c = $empresa_data->theme_color_scrollbar ?? '#2563EB';
            ?>
            --radius-sm: <?= $r_sm ?>;
            --radius-md: <?= $r_md ?>;
            --radius-lg: <?= $r_lg ?>;
            --shadow-md: <?= $s_md ?>;
            --shadow-lg: <?= ($s_level == '0') ? 'none' : (($s_level == '2') ? '0 25px 50px rgba(0,0,0,0.2)' : '0 20px 40px '.$s_color) ?>;
        }

        /* HEAVY UI OVERRIDES */
        ::selection { background-color: var(--selection-bg); }
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: var(--bg-main); }
        ::-webkit-scrollbar-thumb { background: <?= $scrollbar_c ?>; border-top: 5px solid var(--bg-main); border-bottom: 5px solid var(--bg-main); }
        
        /* Navigation Overrides */
        .corporate-navbar { background: var(--theme-nav-bg) !important; border-bottom-color: var(--border-color) !important; }
        .nav-link { color: var(--theme-nav-text) !important; }
        .nav-link:hover, .nav-link.active { color: var(--core-secondary) !important; }
        
        /* Typography & Conversions - Less aggressive to allow utility overrides */
        .product-price, .cart-total, .text-primary-theme, #precio_web { color: var(--theme-price) !important; }
        h1, h2, h3, h4, h5, h6, 
        .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 { 
            color: var(--text-titles); 
            opacity: 1 !important;
            -webkit-font-smoothing: antialiased;
        }
        a:not(.btn):not(.nav-link) { color: var(--text-link); }
        a:not(.btn):not(.nav-link):hover { color: var(--core-secondary); }
        
        /* State Badges */
        .badge.bg-success { background-color: var(--theme-success) !important; }
        .badge.bg-danger { background-color: var(--theme-danger) !important; }
        .badge.bg-warning { background-color: var(--theme-warning) !important; }
        .btn-primary { background-color: var(--core-secondary); border-color: var(--core-secondary); }
        .btn-primary:hover { background-color: var(--core-secondary-hover); border-color: var(--core-secondary-hover); }

        /* Independent Footer Overrides */
        footer { background-color: var(--footer-bg) !important; color: var(--footer-text) !important; border-top-color: var(--core-secondary) !important; }
        footer h1, footer h2, footer h3, footer h4, footer h5, footer h6 { color: var(--footer-text) !important; }
        footer a { color: var(--footer-link) !important; }
        footer a:hover { color: var(--footer-link-hover) !important; }
        footer p, footer li { color: var(--footer-text) !important; opacity: 0.85; }

        /* Section Overlays & Headers */
        .hero-corporate { background-color: var(--core-primary); }
        
        /* Branded Icons & functional protection */
        .bi:not(.btn .bi):not(footer .bi):not(.badge .bi):not(.bi-heart):not(.bi-heart-fill) { color: var(--core-icons); }
        .nav-utilities .bi { color: var(--theme-nav-icon) !important; }
        .bi-whatsapp { color: #FFF !important; }
        .bi-heart, .bi-heart-fill { color: #EF4444 !important; }

        /* ADVANCED TRANSFORMATION V5.0 */
        .catalog-hero-band, .catalog-offer { 
            background: linear-gradient(135deg, var(--core-primary) 0%, var(--core-primary) 40%, var(--core-secondary) 100%) !important; 
        }
        .catalog-offer__price, .catalog-offer__eyebrow { color: var(--core-accent) !important; }
        .catalog-page-wrapper { background-color: var(--bg-main) !important; }
        .sidebar-cat-item.is-active { 
            background: var(--core-secondary) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px var(--selection-bg) !important;
        }
        .sidebar-cat-item.is-active * { color: #ffffff !important; }
        .sidebar-cat-item:hover { 
            background: var(--selection-bg) !important; 
            color: var(--core-primary) !important; 
            font-weight: 700;
        }
        .sidebar-cat-item:hover * { color: var(--core-primary) !important; }
        
        /* Interactive Elements */
        .form-control:focus, .form-select:focus { 
            border-color: var(--core-secondary) !important; 
            box-shadow: 0 0 0 4px var(--selection-bg) !important; 
        }
        .btn-dark { background-color: var(--core-primary) !important; border-color: var(--core-primary) !important; }
        .btn-dark:hover { background-color: #000 !important; filter: brightness(1.2); }
        
        /* Modals & Overlays */
        .modal-content { background-color: var(--bg-alt) !important; border-color: var(--border-color) !important; }
        .corporate-dropdown { background: var(--bg-alt) !important; border-color: var(--border-color) !important; }
        .mega-menu-link:hover { background: var(--bg-main) !important; }
        
        /* Global Shadow Tints */
        .card, .post-card, .shadow-sm { box-shadow: 0 8px 16px -4px var(--selection-bg) !important; }
    </style>
    
    <script>
        const originalFetch = window.fetch;
        window.fetch = async function() {
            let [resource, config] = arguments;
            if(config === undefined && resource instanceof Request) {
                if (resource.method !== 'GET' && resource.method !== 'HEAD') {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (token && !resource.headers.has('X-CSRF-TOKEN')) {
                        resource.headers.append('X-CSRF-TOKEN', token);
                    }
                }
            } else if (config && (config.method && !['GET', 'HEAD'].includes(config.method.toUpperCase()))) {
                config.headers = config.headers || {};
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (token) {
                    if (config.headers instanceof Headers && !config.headers.has('X-CSRF-TOKEN')) {
                        config.headers.append('X-CSRF-TOKEN', token);
                    } else if (!(config.headers instanceof Headers) && !config.headers['X-CSRF-TOKEN']) {
                        config.headers['X-CSRF-TOKEN'] = token;
                    }
                }
            }
            return originalFetch(resource, config);
        };
    </script>
    <script src="<?=base_url?>assets/js/utils.js"></script>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg sticky-top corporate-navbar bg-white">
        <div class="container-fluid px-4 px-xl-5 align-items-center py-2">
            
            <a class="navbar-brand text-uppercase fw-bold d-flex align-items-center gap-2" href="<?=base_url?>">
                <?php 
                $header_logo = $empresa_data->logo ?? '';
                if(!empty($header_logo)):
                    $header_logo_src = (strpos($header_logo, 'http') === 0) ? $header_logo : base_url . 'assets/img/logo/' . $header_logo;
                ?>
                    <img src="<?= htmlspecialchars($header_logo_src) ?>" alt="Logo" height="42" style="object-fit: contain; max-width: 160px;">
                <?php else: ?>
                    <div class="brand-icon-placeholder bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-hexagon-fill fs-5"></i>
                    </div>
                <?php endif; ?>
                <span class="brand-text text-dark tracking-tight" style="font-weight: 800; letter-spacing: -0.03em;"><?=$empresa_data->nombre_empresa?></span>
            </a>

            <button class="navbar-toggler border-0 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'home/index') !== false || $_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '/aitanasfablab/') ? 'active' : '' ?>" href="<?=base_url?>">Inicio</a>
                    </li>
                    
                    <?php if (Utils::isModuleActive('module_ecommerce')): ?>
                    <li class="nav-item position-static dropdown">
                        <a class="nav-link dropdown-toggle <?= (strpos($_SERVER['REQUEST_URI'], 'storeproduct') !== false || strpos($_SERVER['REQUEST_URI'], 'storecategory') !== false) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static">Catálogo</a>
                        <div class="dropdown-menu shadow-lg w-100 border-0 rounded-0 rounded-bottom-4 p-0 corporate-dropdown" style="background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(15px); top: 100%; margin-top: 0 !important; border-top: 1px solid rgba(0,0,0,0.05) !important;">
                            <div class="container-fluid px-4 py-4" style="max-width: 1200px; margin: 0 auto;">
                                <div class="row w-100 align-items-center gx-lg-5">
                                    <div class="col-md-4 mb-4 mb-md-0">
                                      <div class="bg-light rounded-4 p-4 border border-light shadow-sm h-100">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="bi bi-stars"></i>
                                            </div>
                                            <h4 class="fw-bold tracking-tight mb-0" style="color: var(--core-primary);">Nuestra Colección</h4>
                                        </div>
                                        <p class="text-muted small mb-4 lh-lg">Descubre nuestros productos organizados por categorías. Equipamiento, piezas y soluciones con calidad profesional.</p>
                                        <a href="<?=base_url?>storeproduct/index" class="btn btn-outline-primary rounded-pill fw-bold w-100 transition-all hover-transform-y">
                                            Ver Todo el Catálogo <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                      </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row g-3">
                                            <?php
                                            require_once '../app/core/Database.php';
                                            $_conn_cat_menu = (new Database())->getConnection();
                                            try {
                                                // Get top categories for mega menu
                                                $_cats_menu = $_conn_cat_menu->query("SELECT id, nombre FROM categorias LIMIT 9")->fetchAll(PDO::FETCH_ASSOC);
                                                $i = 0;
                                                if(!empty($_cats_menu)):
                                                    foreach($_cats_menu as $cat):
                                                        // Generate slightly different copper/blue gradients for placeholder images
                                                        $deg = 45 + ($i * 15);
                                                        $bg_placeholder = "background: linear-gradient({$deg}deg, #1E293B 0%, rgba(37,99,235,0.8) 100%);";
                                                        if($i % 3 == 0) $bg_placeholder = "background: linear-gradient({$deg}deg, #0A0F1C 0%, rgba(181,131,90,0.8) 100%);";
                                                        $i++;
                                            ?>
                                            <div class="col-md-4 col-6">
                                                <a href="<?=base_url?>storeproduct/index?categoria=<?=$cat['id']?>" class="text-decoration-none text-dark d-flex align-items-center p-2 rounded-3 transition-colors hover-bg-light group mega-menu-link">
                                                    
                                                    <!-- Category Image Placeholder -->
                                                    <div class="rounded-3 d-flex align-items-center justify-content-center me-3 group-hover-bg-primary transition-all shadow-sm flex-shrink-0" style="width: 48px; height: 48px; <?=$bg_placeholder?> box-shadow: inset 0 0 10px rgba(0,0,0,0.2);">
                                                        <span class="text-white fw-bold fs-5 opacity-75"><?=strtoupper(substr($cat['nombre'], 0, 1))?></span>
                                                    </div>
                                                    
                                                    <div>
                                                        <h6 class="mb-0 fw-bold tracking-tight text-dark" style="font-size: 0.9rem;"><?=$cat['nombre']?></h6>
                                                        <small class="text-primary fw-medium" style="font-size: 0.7rem; opacity: 0; transition: opacity 0.2s; visibility: hidden;">Explorar <i class="bi bi-chevron-right" style="font-size: 0.6rem;"></i></small>
                                                    </div>
                                                </a>
                                            </div>
                                            <style>
                                                .mega-menu-link:hover .text-primary { opacity: 1 !important; visibility: visible !important; }
                                            </style>
                                            <?php endforeach; endif; } catch(Exception $e) {} ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'home/servicios') !== false) ? 'active' : '' ?>" 
                           href="<?=base_url?>home/servicios">
                            <i class="bi bi-tools me-1"></i>Servicios
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (strpos($_SERVER['REQUEST_URI'], 'home/projects') !== false || strpos($_SERVER['REQUEST_URI'], 'home/blog') !== false) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">Compañía</a>
                        <ul class="dropdown-menu border-0 shadow-lg corporate-dropdown rounded-4 p-3 fade-down">
                            <li><a class="dropdown-item rounded py-2" href="<?=base_url?>home/projects"><i class="bi bi-briefcase-fill me-2 text-muted"></i>Proyectos B2B</a></li>
                            <li><a class="dropdown-item rounded py-2" href="<?=base_url?>home/blog"><i class="bi bi-journal-text me-2 text-muted"></i>Noticias & Blog</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'storecontact') !== false) ? 'active' : '' ?>" href="<?=base_url?>storecontact/index">Contacto</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center nav-utilities gap-4 mt-3 mt-lg-0">
                    <?php if (Utils::isModuleActive('module_ecommerce')): ?>
                    <!-- Search Trigger -->
                    <button class="btn btn-link text-dark p-0 border-0 hover-primary transition-all d-none d-lg-block" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="bi bi-search fs-5"></i>
                    </button>
                    <!-- Mobile Search inline -->
                    <form class="d-flex d-lg-none w-100" action="<?=base_url?>storeproduct/buscar" method="POST">
    <?= Utils::csrfField(); ?>
                        <div class="input-group">
                            <input class="form-control" type="search" name="busqueda" placeholder="Buscar..." required>
                            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                    
                    <!-- Cart Link to Full Page -->
                    <?php $stats = Utils::statsCarrito(); ?>
                    <a href="<?=base_url?>storecart/index" class="position-relative text-dark text-decoration-none hover-primary transition-all btn btn-link p-0 border-0" role="button">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span id="navCartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm <?= ($stats['count']>0)?'cart-badge-pulse':'' ?>" style="font-size: 0.65rem;">
                            <?=$stats['count']?>
                        </span>
                    </a>
                    <?php endif; ?>
                    
                    <!-- Account Dropdown -->
                    <div class="dropdown">
                        <a class="btn btn-dark rounded-pill d-flex align-items-center px-4 py-2 shadow-sm" href="#" role="button" data-bs-toggle="dropdown">
                            <?php if(isset($_SESSION['identity']) && !empty($_SESSION['identity']->imagen)): ?>
                                <?php 
                                    $img = $_SESSION['identity']->imagen;
                                    $img_src = (strpos($img, 'http') === 0) ? $img : base_url.'assets/img/users/'.$img;
                                ?>
                                <img src="<?=$img_src?>" class="rounded-circle me-2" width="24" height="24" style="object-fit: cover;">
                            <?php else: ?>
                                <i class="bi bi-person-circle me-2 fs-5"></i>
                            <?php endif; ?>
                            <span class="fw-bold tracking-wide small text-uppercase">Portal Cliente</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg corporate-dropdown rounded-4 p-3 mt-3 fade-down">
                            <?php if(isset($_SESSION['identity'])): ?>
                                <li>
                                    <div class="px-3 py-2 bg-light rounded mb-2">
                                        <small class="text-muted d-block uppercase tracking-wide">Usuario</small>
                                        <span class="fw-bold text-dark"><?=$_SESSION['identity']->nombre?></span>
                                    </div>
                                </li>
                                
                                <?php if(isset($_SESSION['admin'])): ?>
                                    <li><a class="dropdown-item rounded py-2 fw-bold text-primary" href="<?=base_url?>reporte/index"><i class="bi bi-speedometer2 me-2"></i>Panel de Control</a></li>
                                    <li><hr class="dropdown-divider my-2"></li>
                                <?php endif; ?>

                                <?php if (Utils::isModuleActive('module_ecommerce')): ?>
                                <li><a class="dropdown-item rounded py-2" href="<?=base_url?>storeorder/mis_pedidos"><i class="bi bi-box-seam me-2 text-muted"></i>Mis Pedidos</a></li>
                                <?php endif; ?>
                                
                                <?php if (Utils::isModuleActive('module_eco_mensajeria')): ?>
                                <li><a class="dropdown-item rounded py-2" href="<?=base_url?>storemensaje/index"><i class="bi bi-chat-dots me-2 text-info"></i>Mensajería</a></li>
                                <?php endif; ?>
                                
                                <?php if (Utils::isModuleActive('module_ecommerce') && Utils::isModuleActive('module_eco_favoritos')): ?>
                                <li><a class="dropdown-item rounded py-2" href="<?=base_url?>storefavorite/index"><i class="bi bi-heart me-2 text-danger"></i>Mis Favoritos</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item rounded py-2" href="<?=base_url?>storeuser/mis_datos"><i class="bi bi-person-vcard me-2 text-muted"></i>Mis Datos</a></li>
                                <li><hr class="dropdown-divider my-2"></li>
                                <li><a class="dropdown-item rounded py-2 text-danger fw-medium" href="<?=base_url?>storeuser/logout"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a></li>

                            <?php else: ?>
                                <li>
                                    <button class="dropdown-item rounded py-2 fw-bold text-primary mb-1 text-center border-0 bg-transparent w-100" 
                                            onclick="openAuthModal('login')">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item rounded py-2 text-center bg-light border-0 w-100" 
                                            onclick="openAuthModal('registro')">
                                        <i class="bi bi-person-plus me-2"></i>Crear Cuenta Gratis
                                    </button>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-body p-0">
                    <form class="d-flex w-100 m-0" action="<?=base_url?>storeproduct/buscar" method="POST">
    <?= Utils::csrfField(); ?>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-0 ps-4 text-muted"><i class="bi bi-search"></i></span>
                            <input class="form-control border-0 py-4 shadow-none fs-4" type="search" name="busqueda" placeholder="Buscar servicios o artículos..." required autofocus>
                            <button class="btn btn-primary px-5 fw-bold" type="submit">BUSCAR</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/_cart_drawer.php'; ?>
<?php require_once __DIR__ . '/_auth_modal.php'; ?>