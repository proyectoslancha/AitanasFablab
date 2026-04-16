<ul class="nav nav-pills flex-column mb-auto">

    <div class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 11px; letter-spacing: 1px;">Gestión</div>

    <li class="nav-item">
        <a href="<?= BASE_URL ?>/producto/index" class="nav-link text-white d-flex justify-content-between align-items-center <?= (strpos($_SERVER['REQUEST_URI'], '/producto') !== false && strpos($_SERVER['REQUEST_URI'], '/producto/crear') === false) ? 'active shadow-sm' : '' ?>">
            <div><i class="bi bi-box-seam me-2"></i> Inventario</div>
            <?php if(isset($stock_bajo) && $stock_bajo > 0): ?><span class="badge bg-danger rounded-pill"><?= $stock_bajo ?></span><?php endif; ?>
        </a>
    </li>
    
    <?php if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 'admin'): ?>
        <li><a href="<?= BASE_URL ?>/producto/crear" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/producto/crear') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-plus-circle me-2"></i> Nuevo Producto</a></li>
        <li><a href="<?= BASE_URL ?>/categoria/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/categoria') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-tags-fill me-2"></i> Categorías</a></li>
    <?php endif; ?>

    <li><a href="<?= BASE_URL ?>/cliente/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/cliente') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-people me-2"></i> Clientes</a></li>
    <?php if(Utils::isModuleActive('module_etiquetas')): ?>
    <li><a href="<?= BASE_URL ?>/etiqueta/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/etiqueta') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-upc-scan me-2"></i> Códigos de Barra</a></li>
    <?php endif; ?>
    <?php if(Utils::isModuleActive('module_merma')): ?>
    <li><a href="<?= BASE_URL ?>/movimiento/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/movimiento') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-arrow-left-right me-2"></i> Mermas</a></li>
    <?php endif; ?>
    <li><a href="<?= BASE_URL ?>/pedido/gestion" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/pedido') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-bag-check-fill me-2" style="color:#00D2FF;"></i> Trazabilidad y Pedidos</a></li>
    <?php if(Utils::isModuleActive('module_eco_reportes')): ?>
    <li><a href="<?= BASE_URL ?>/reporte/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/reporte') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-bar-chart-fill me-2"></i> Reportes</a></li>
    <?php endif; ?>

    <?php if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 'admin'): ?>
        <li class="mt-3 border-top pt-2">
            <div class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 11px; letter-spacing: 1px;">Administración</div>
            <?php if(Utils::isModuleActive('module_compras')): ?>
            <a href="<?= BASE_URL ?>/compra/crear" class="nav-link text-white fw-bold <?= (strpos($_SERVER['REQUEST_URI'], '/compra') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-cart-plus-fill me-2"></i> Ingresar Compra</a>
            <?php endif; ?>
            <?php if(Utils::isModuleActive('module_ope_proveedores')): ?>
            <a href="<?= BASE_URL ?>/proveedor/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/proveedor') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-truck me-2"></i> Proveedores</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/usuario/index" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/usuario') !== false) ? 'active shadow-sm' : '' ?>"><i class="bi bi-people-fill me-2"></i> Equipo / Usuarios</a>
        </li>
    <?php endif; ?>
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