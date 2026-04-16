<ul class="nav nav-pills flex-column mb-auto">

    <div class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 11px; letter-spacing: 1px;">Gestor Web (CMS)</div>

    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webcms/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webcms') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-layout-text-window-reverse me-2"></i> Textos Generales</div>
        </a>
    </li>
    
    <?php if(Utils::isModuleActive('module_web_servicios')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webservicio/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webservicio') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-box-seam me-2"></i> Servicios</div>
        </a>
    </li>
    <?php endif; ?>

    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/mensaje/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/mensaje') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-chat-dots me-2"></i> Mensajería</div>
            <?php if(isset($mensajes_sin_leer) && $mensajes_sin_leer > 0): ?><span class="badge bg-danger rounded-pill"><?= $mensajes_sin_leer ?></span><?php endif; ?>
        </a>
    </li>

    <?php if(Utils::isModuleActive('module_web_slider')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webslider/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webslider') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-collection-play me-2"></i> Slider Principal</div>
        </a>
    </li>
    <?php endif; ?>

    
    <?php if(Utils::isModuleActive('module_web_galeria')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webgaleria/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webgaleria') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-images me-2"></i> Galería Home</div>
        </a>
    </li>
    <?php endif; ?>

    <?php if(Utils::isModuleActive('module_web_blog')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webarticulo/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webarticulo') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-journal-text me-2"></i> Blog / Noticias</div>
        </a>
    </li>
    <?php endif; ?>

    <?php if(Utils::isModuleActive('module_web_proyectos')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webproyecto/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webproyecto') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-briefcase me-2"></i> Portafolio</div>
        </a>
    </li>
    <?php endif; ?>

    <?php if(Utils::isModuleActive('module_web_faq')): ?>
    <li class="nav-item mt-1">
        <a href="<?= BASE_URL ?>/webfaq/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webfaq') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-patch-question me-2"></i> FAQs</div>
        </a>
    </li>
    <?php endif; ?>

    <li class="nav-item mt-1 border-top border-secondary border-opacity-25 pt-2 mt-3">
        <a href="<?= BASE_URL ?>/webconfig/temas" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webconfig/temas') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-palette me-2"></i> Personalización</div>
        </a>
    </li>
    <li class="nav-item">
        <a href="<?= BASE_URL ?>/webconfig/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/webconfig/index') !== false || ($_SERVER['REQUEST_URI'] == BASE_URL.'/webconfig/')) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-sliders2 me-2"></i> Configuración Web</div>
        </a>
    </li>
</ul>

<hr>

<div class="mt-auto pt-3">
    <div class="d-flex align-items-center text-white mb-3 px-2">
        <div class="bg-primary rounded-circle d-flex justify-content-center align-items-center me-3 text-uppercase fw-bold shadow-sm" style="width: 40px; height: 40px; font-size: 1.2rem;">
            <?= substr($_SESSION['user_nombre'] ?? 'U', 0, 1) ?>
        </div>
        <div>
            <strong class="d-block lh-1 text-white"><?= $_SESSION['user_nombre'] ?? 'Admin Principal' ?></strong>
            <small class="text-accent-cyan" style="font-size: 0.8rem; color: #00D2FF;"><?= ucfirst($_SESSION['user_rol'] ?? 'Administrador') ?></small>
        </div>
    </div>
    
    <ul class="nav flex-column mb-0">
        <li class="nav-item">
            <a class="nav-link text-white py-2 <?= (strpos($_SERVER['REQUEST_URI'], '/perfil') !== false) ? 'active shadow-sm' : '' ?>" href="<?= BASE_URL ?>/perfil/index">
                <i class="bi bi-person-gear me-2"></i> Mi Perfil
            </a>
        </li>
        <li class="nav-item mt-1">
            <a class="nav-link text-danger py-2" style="color: #EF4444 !important;" href="<?= BASE_URL ?>/auth/logout">
                <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
            </a>
        </li>
    </ul>
</div>
