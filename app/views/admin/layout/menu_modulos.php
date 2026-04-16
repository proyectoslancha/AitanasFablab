<ul class="nav nav-pills flex-column mb-auto">

    <div class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 11px; letter-spacing: 1px;">Ecosistema Global</div>

    <li class="nav-item">
        <a href="<?= BASE_URL ?>/modulos/ver/ecommerce" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/modulos/ver/ecommerce') !== false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-shop me-2"></i> Core: E-Commerce</div>
        </a>
    </li>

    <li>
        <a href="<?= BASE_URL ?>/modulos/ver/web" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/modulos/ver/web') !== false) ? 'active shadow-sm' : '' ?>">
            <i class="bi bi-globe me-2"></i> Core: Portal Web
        </a>
    </li>

    <li>
        <a href="<?= BASE_URL ?>/modulos/ver/operaciones" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/modulos/ver/operaciones') !== false) ? 'active shadow-sm' : '' ?>">
            <i class="bi bi-gear-wide-connected me-2"></i> Plugins Operativos
        </a>
    </li>

</ul>

<hr>

<div class="mt-auto pt-3">
    <div class="d-flex align-items-center text-white mb-3 px-2">
        <div class="bg-warning rounded-circle d-flex justify-content-center align-items-center me-3 text-uppercase fw-bold shadow-sm" style="width: 40px; height: 40px; font-size: 1.2rem; color: #000;">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div>
            <strong class="d-block lh-1 text-white">Súper Admin</strong>
            <small class="text-warning" style="font-size: 0.8rem;">Modo Estructural</small>
        </div>
    </div>
    
    <ul class="nav flex-column mb-0">
        <li class="nav-item">
            <a class="nav-link text-white py-2" href="<?= BASE_URL ?>/producto/index">
                <i class="bi bi-arrow-left-circle me-2"></i> Salir de Configuración
            </a>
        </li>
    </ul>
</div>
