<?php
require_once '../app/core/Database.php';

$_cat_activa = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
$currentSort = isset($_GET['sort']) ? $_GET['sort'] : 'new';

$_conn_cat = (new Database())->getConnection();
$_cats = $_conn_cat
    ->query("SELECT MAX(id) as id, nombre, MAX(icono) as icono FROM categorias WHERE activo = 1 GROUP BY nombre ORDER BY id ASC")
    ->fetchAll(PDO::FETCH_ASSOC);

$activeFilters = 0;
if(isset($_GET['min_price']) && $_GET['min_price'] !== '') $activeFilters++;
if(isset($_GET['max_price']) && $_GET['max_price'] !== '') $activeFilters++;
if(isset($_GET['sort']) && $_GET['sort'] !== '' && $_GET['sort'] !== 'new') $activeFilters++;

$chips = [];
if(isset($_GET['min_price']) || isset($_GET['max_price'])) {
    $min = $_GET['min_price'] ?? '';
    $max = $_GET['max_price'] ?? '';
    $label = 'Precio';
    if($min !== '' && $max !== '') $label .= ' ' . Utils::getMonedaSymbol() . ' ' . $min . ' - ' . Utils::getMonedaSymbol() . ' ' . $max;
    elseif($min !== '') $label .= ' desde ' . Utils::getMonedaSymbol() . ' ' . $min;
    elseif($max !== '') $label .= ' hasta ' . Utils::getMonedaSymbol() . ' ' . $max;
    $chips['price'] = $label;
}
if(isset($_GET['sort']) && $_GET['sort'] !== '' && $_GET['sort'] !== 'new') {
    $mapSort = [
        'new'        => 'Más recientes',
        'price_asc'  => 'Precio ascendente',
        'price_desc' => 'Precio descendente',
        'name_asc'   => 'Nombre A-Z'
    ];
    $chips['sort'] = 'Orden: ' . ($mapSort[$_GET['sort']] ?? $_GET['sort']);
}
?>

<?php if(isset($ofertas) && $ofertas->num_rows > 0 && !isset($_GET['page']) && !isset($_GET['sort'])): ?>
<div id="carouselOfertas" class="carousel slide catalog-hero-carousel" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php $active = true; while($oferta = $ofertas->fetch_object()): ?>
        <div class="carousel-item <?= $active ? 'active' : '' ?>" data-bs-interval="6000">
            <div class="catalog-offer row g-0 align-items-center">
                <div class="col-lg-6 p-4 p-lg-5">
                    <span class="catalog-offer__eyebrow"><i class="bi bi-lightning-charge-fill me-1"></i>Oferta destacada</span>
                    <h2 class="catalog-offer__title"><?= htmlspecialchars($oferta->nombre) ?></h2>
                    <p class="catalog-offer__desc"><?= htmlspecialchars(substr((string)$oferta->descripcion, 0, 110)) ?>...</p>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <span class="catalog-offer__price"><?= Utils::formatPrice($oferta->precio) ?></span>
                        <a href="<?=base_url?>storeproduct/ver?id=<?=$oferta->id?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                            Ver producto <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="catalog-offer__media">
                        <img src="<?=Utils::showImage($oferta->imagen)?>" alt="<?= htmlspecialchars($oferta->nombre) ?>" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
        <?php $active = false; endwhile; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselOfertas" data-bs-slide="prev">
        <span class="carousel-control-prev-icon catalog-offer__control" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselOfertas" data-bs-slide="next">
        <span class="carousel-control-next-icon catalog-offer__control" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
</div>
<?php endif; ?>

<div id="catalog-container" class="position-relative catalog-page-wrapper" aria-busy="false">

<!-- ===== GLOBAL BREADCRUMB ===== -->
<nav class="catalog-global-breadcrumb" aria-label="Ruta de navegación">
    <a href="<?=base_url?>"><i class="bi bi-house-door-fill"></i> Inicio</a>
    <i class="bi bi-chevron-right"></i>
    <?php if($_cat_activa > 0): ?>
        <a href="<?=base_url?>storeproduct/index">Catálogo</a>
        <i class="bi bi-chevron-right"></i>
        <?php foreach($_cats as $_c): if((int)$_c['id'] === $_cat_activa): ?>
        <span><?= htmlspecialchars($_c['nombre']) ?></span>
        <?php endif; endforeach; ?>
    <?php else: ?>
        <span>Catálogo</span>
    <?php endif; ?>
</nav>

<div class="catalog-layout">

    <!-- ===== SIDEBAR ===== -->
    <aside class="catalog-sidebar" id="catalogSidebar">
        <div class="sidebar-inner">

            <!-- Close button (mobile only) -->
            <button type="button" class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn">
                <i class="bi bi-x-lg"></i>
            </button>

            <!-- Categories -->
            <div class="sidebar-section">
                <h6 class="sidebar-section__title"><i class="bi bi-grid-3x3-gap me-2"></i>Categorías</h6>
                <nav class="sidebar-cat-nav">
                    <a href="<?=base_url?>storeproduct/index" class="sidebar-cat-item <?= $_cat_activa === 0 ? 'is-active' : '' ?>">
                        <span>Todos los productos</span>
                        <i class="bi bi-chevron-right sidebar-cat-item__arrow"></i>
                    </a>
                    <?php if (!empty($_cats)): ?>
                        <?php foreach ($_cats as $_c): ?>
                        <a href="<?=base_url?>storeproduct/index?categoria=<?= (int)$_c['id'] ?>"
                           class="sidebar-cat-item <?= $_cat_activa === (int)$_c['id'] ? 'is-active' : '' ?>">
                            <span><?= htmlspecialchars($_c['nombre']) ?></span>
                            <i class="bi bi-chevron-right sidebar-cat-item__arrow"></i>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </nav>
            </div>

            <!-- Price Filter -->
            <div class="sidebar-section">
                <h6 class="sidebar-section__title"><i class="bi bi-tag me-2"></i>Filtrar por precio</h6>
                <form action="<?=base_url?>storeproduct/index" method="GET" id="filterForm" class="sidebar-price-form">
                    <?php if($_cat_activa > 0): ?>
                        <input type="hidden" name="categoria" value="<?=$_cat_activa?>">
                    <?php endif; ?>
                    <?php if(isset($_GET['sort']) && $_GET['sort'] !== ''): ?>
                        <input type="hidden" name="sort" value="<?=htmlspecialchars($_GET['sort'])?>">
                    <?php endif; ?>
                    <div class="sidebar-price-inputs">
                        <div class="sidebar-price-field">
                            <label>Mínimo</label>
                            <input type="number" name="min_price" class="form-control sidebar-input" placeholder="S/ 0" value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">
                        </div>
                        <div class="sidebar-price-sep">—</div>
                        <div class="sidebar-price-field">
                            <label>Máximo</label>
                            <input type="number" name="max_price" class="form-control sidebar-input" placeholder="S/ ∞" value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold mt-3">Aplicar filtro</button>
                    <?php if($activeFilters > 0): ?>
                    <a href="<?=base_url?>storeproduct/index<?= $_cat_activa > 0 ? '?categoria=' . $_cat_activa : '' ?>" class="sidebar-clear-link">
                        <i class="bi bi-x-circle me-1"></i>Limpiar filtros (<?= $activeFilters ?>)
                    </a>
                    <?php endif; ?>
                </form>
            </div>

        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="catalog-main">

        <!-- Page Header — Catalog Hero Band -->
        <div class="catalog-hero-band">
            <div class="catalog-hero-band__bg-deco" aria-hidden="true">
                <span></span><span></span><span></span>
                <span></span><span></span><span></span>
            </div>

            <div class="catalog-hero-band__body">
                <!-- Title -->
                <h1 class="catalog-hero-band__title">
                    <?php if($_cat_activa > 0): ?>
                        <?php foreach($_cats as $_c): if((int)$_c['id'] === $_cat_activa): ?>
                        <?= htmlspecialchars($_c['nombre']) ?>
                        <?php endif; endforeach; ?>
                    <?php else: ?>
                        Catálogo de Productos
                    <?php endif; ?>
                </h1>
                <p class="catalog-hero-band__sub">Encuentra piezas, materiales y soluciones para tu próximo proyecto.</p>

                <!-- Stat pills -->
                <div class="catalog-hero-band__stats">
                    <?php $totalRef2 = isset($total_products) ? (int)$total_products : (int)$productos->num_rows; ?>
                    <div class="chb-stat">
                        <i class="bi bi-box-seam-fill chb-stat__icon"></i>
                        <span><strong><?= $totalRef2 ?></strong> producto<?= $totalRef2 !== 1 ? 's' : '' ?></span>
                    </div>
                    <div class="chb-stat">
                        <i class="bi bi-tags-fill chb-stat__icon"></i>
                        <span><strong><?= count($_cats) ?></strong> categorías</span>
                    </div>
                    <div class="chb-stat">
                        <i class="bi bi-truck chb-stat__icon"></i>
                        <span>Envío a todo el país</span>
                    </div>
                </div>
            </div>

            <!-- Decorative icon cluster -->
            <div class="catalog-hero-band__deco" aria-hidden="true">
                <div class="chb-icon-grid">
                    <div class="chb-icon-cell chb-icon-cell--lg"><i class="bi bi-boxes"></i></div>
                    <div class="chb-icon-cell"><i class="bi bi-cpu"></i></div>
                    <div class="chb-icon-cell"><i class="bi bi-scissors"></i></div>
                    <div class="chb-icon-cell"><i class="bi bi-layers-fill"></i></div>
                    <div class="chb-icon-cell chb-icon-cell--accent"><i class="bi bi-star-fill"></i></div>
                    <div class="chb-icon-cell"><i class="bi bi-tools"></i></div>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="catalog-toolbar-new">
            <!-- Product count pill -->
            <div class="catalog-toolbar-new__count">
                <?php $totalRef = isset($total_products) ? (int)$total_products : (int)$productos->num_rows; ?>
                <i class="bi bi-box-seam me-1 opacity-50"></i>
                <strong><?= $totalRef ?></strong>&nbsp;producto<?= $totalRef !== 1 ? 's' : '' ?>
            </div>

            <!-- Active filter chips (inline in toolbar) -->
            <?php if(!empty($chips)): ?>
            <div class="filter-chips-row">
                <?php foreach($chips as $key => $label): ?>
                <?php
                    $params = $_GET;
                    if($key === 'price') { unset($params['min_price'], $params['max_price']); }
                    if($key === 'sort')  { unset($params['sort']); }
                    $chipUrl = base_url . 'storeproduct/index';
                    if(!empty($params)) $chipUrl .= '?' . http_build_query($params);
                ?>
                <a href="<?=$chipUrl?>" class="filter-chip">
                    <span><?= htmlspecialchars($label) ?></span>
                    <i class="bi bi-x"></i>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Spacer -->
            <div class="flex-grow-1 d-none d-md-block"></div>

            <!-- Mobile sidebar toggle -->
            <button type="button" class="btn catalog-toolbar-filter-btn d-lg-none" id="sidebarToggleBtn">
                <i class="bi bi-sliders2"></i>
                <?php if($activeFilters > 0): ?>
                <span class="catalog-filter-dot"></span>
                <?php endif; ?>
            </button>

            <!-- Custom sort dropdown -->
            <?php
                $sortLabels = [
                    'new'        => ['label' => 'Más recientes',    'icon' => 'bi-clock-history'],
                    'price_asc'  => ['label' => 'Precio: ↑ menor',  'icon' => 'bi-sort-numeric-down'],
                    'price_desc' => ['label' => 'Precio: ↓ mayor',  'icon' => 'bi-sort-numeric-up'],
                    'name_asc'   => ['label' => 'Nombre A-Z',       'icon' => 'bi-sort-alpha-down'],
                ];
                $activeSort = $sortLabels[$currentSort] ?? $sortLabels['new'];
            ?>
            <form id="sortFormTop" action="<?=base_url?>storeproduct/index" method="GET" style="display:none;">
                <?php if($_cat_activa > 0): ?><input type="hidden" name="categoria" value="<?=$_cat_activa?>"><?php endif; ?>
                <?php if(isset($_GET['min_price']) && $_GET['min_price'] !== ''): ?><input type="hidden" name="min_price" value="<?=htmlspecialchars($_GET['min_price'])?>"><?php endif; ?>
                <?php if(isset($_GET['max_price']) && $_GET['max_price'] !== ''): ?><input type="hidden" name="max_price" value="<?=htmlspecialchars($_GET['max_price'])?>"><?php endif; ?>
                <input type="hidden" name="sort" id="sortHiddenInput" value="<?= htmlspecialchars($currentSort) ?>">
            </form>

            <div class="dropdown catalog-sort-dropdown">
                <button class="catalog-sort-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi <?= $activeSort['icon'] ?> catalog-sort-btn__icon"></i>
                    <span class="catalog-sort-btn__label"><?= $activeSort['label'] ?></span>
                    <i class="bi bi-chevron-down catalog-sort-btn__caret"></i>
                </button>
                <ul class="dropdown-menu catalog-sort-menu dropdown-menu-end">
                    <li class="catalog-sort-menu__header">Ordenar por</li>
                    <?php foreach($sortLabels as $val => $opt): ?>
                    <li>
                        <button class="catalog-sort-menu__item <?= $currentSort === $val ? 'is-active' : '' ?>"
                                type="button"
                                onclick="applySortOption('<?= $val ?>')">
                            <span class="catalog-sort-menu__item-icon"><i class="bi <?= $opt['icon'] ?>"></i></span>
                            <span><?= $opt['label'] ?></span>
                            <?php if($currentSort === $val): ?>
                            <i class="bi bi-check2 ms-auto catalog-sort-menu__check"></i>
                            <?php endif; ?>
                        </button>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row g-3 g-md-4 catalog-grid">
            <?php if($productos->num_rows == 0): ?>
            <div class="col-12">
                <div class="catalog-empty">
                    <div class="catalog-empty__icon"><i class="bi bi-search"></i></div>
                    <h3>Sin resultados</h3>
                    <p>No encontramos productos con los filtros actuales.</p>
                    <a href="<?=base_url?>storeproduct/index" class="btn btn-primary rounded-pill px-4">Ver todo el catálogo</a>
                </div>
            </div>
            <?php else: ?>
                <?php $cardIndex = 0; ?>
                <?php while($pro = $productos->fetch_object()): ?>
                <div class="col-6 col-md-4 catalog-grid__item" style="--reveal-delay: <?= ($cardIndex % 8) * 45 ?>ms;">
                    <article class="product-card-premium h-100 position-relative <?= $pro->stock <= 0 ? 'is-soldout' : '' ?>">
                        <div class="product-card-premium__image">
                            <?php if($pro->oferta == 'SI'): ?>
                            <div class="product-card-premium__badge">
                                <span class="pcard-badge pcard-badge--offer"><i class="bi bi-lightning-charge-fill me-1"></i>Oferta</span>
                            </div>
                            <?php endif; ?>
                            <?php if($pro->stock <= 0): ?>
                            <div class="product-card-premium__soldout">
                                <span class="pcard-badge pcard-badge--soldout">Agotado</span>
                            </div>
                            <?php endif; ?>
                            <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="d-flex align-items-center justify-content-center w-100 h-100 p-3 p-md-4">
                                <img src="<?=Utils::showImage($pro->imagen)?>" class="img-fluid" alt="<?= htmlspecialchars($pro->nombre) ?>" loading="lazy">
                            </a>
                            <?php if($pro->stock > 0): ?>
                            <div class="product-card-premium__actions-desktop d-none d-md-flex">
                                <button type="button" class="btn btn-primary fw-semibold rounded-pill flex-grow-1 py-2" onclick="quickAddToCart(<?=$pro->id?>, this)">
                                    <i class="bi bi-cart-plus me-1"></i>Agregar
                                </button>
                                <button type="button" class="pcard-icon-btn" title="Vista rápida" onclick="openQuickView(<?=$pro->id?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php
                                    $is_fav   = (isset($favoritos_ids) && in_array($pro->id, $favoritos_ids));
                                    $fav_cls  = $is_fav ? 'pcard-icon-btn--active' : '';
                                    $fav_icon = $is_fav ? 'bi-heart-fill' : 'bi-heart';
                                ?>
                                <button type="button" 
                                        class="pcard-icon-btn fav-toggle-btn <?=$fav_cls?>" 
                                        data-product-id="<?=$pro->id?>"
                                        title="<?=$title_fav ?? 'Favorito'?>" 
                                        onclick="toggleFavorite(event, <?=$pro->id?>, this)">
                                    <i class="bi <?=$fav_icon?>"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="product-card-premium__body d-flex flex-column">
                            <h3 class="product-card-premium__title line-clamp-2 mb-1">
                                <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>"><?= htmlspecialchars($pro->nombre) ?></a>
                            </h3>
                            <div class="product-card-premium__meta mb-2">
                                <?php if($pro->stock > 0): ?>
                                <span class="pcard-stock pcard-stock--in"><i class="bi bi-check-circle-fill"></i><?=$pro->stock?> en stock</span>
                                <?php else: ?>
                                <span class="pcard-stock pcard-stock--out"><i class="bi bi-x-circle-fill"></i>Sin stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-card-premium__price-row mt-auto">
                                <div>
                                    <span class="product-card-premium__price"><?=Utils::formatPrice($pro->precio)?></span>
                                    <?php if(isset($pro->precio_original) && $pro->precio_original > $pro->precio): ?>
                                    <span class="product-card-premium__old-price"><?=Utils::formatPrice($pro->precio_original)?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if($pro->stock > 0): ?>
                                <button type="button" class="btn btn-primary d-md-none rounded-pill px-3 py-1 product-card-premium__add-mobile" onclick="quickAddToCart(<?=$pro->id?>, this)">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
                <?php $cardIndex++; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php
            $url_params = '';
            if($_cat_activa > 0) $url_params .= '&categoria=' . $_cat_activa;
            if(isset($_GET['min_price'])) $url_params .= '&min_price=' . urlencode($_GET['min_price']);
            if(isset($_GET['max_price'])) $url_params .= '&max_price=' . urlencode($_GET['max_price']);
            if(isset($_GET['sort']))      $url_params .= '&sort=' . urlencode($_GET['sort']);
        ?>
        <?php if(isset($total_pages) && $total_pages > 1): ?>
        <nav class="mt-4 pt-2" aria-label="Paginacion de productos">
            <ul class="pagination justify-content-center gap-1 mb-0">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link border-0 text-dark rounded-pill px-3" href="<?=base_url?>storeproduct/index?page=<?=($page-1)?><?=$url_params?>"><i class="bi bi-chevron-left"></i></a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link border-0 rounded-circle d-flex align-items-center justify-content-center fw-bold <?= ($i == $page) ? 'bg-primary text-white border-primary' : 'text-dark' ?>"
                       href="<?=base_url?>storeproduct/index?page=<?=$i?><?=$url_params?>" style="width:40px;height:40px;"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link border-0 text-dark rounded-pill px-3" href="<?=base_url?>storeproduct/index?page=<?=($page+1)?><?=$url_params?>"><i class="bi bi-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>

    </main>

</div><!-- /.catalog-layout -->
</div><!-- /#catalog-container -->

<!-- Mobile Sidebar Backdrop -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const catalogContainer = document.getElementById('catalog-container');
    if(!catalogContainer) return;

    function bindSidebarControls() {
        const btn      = document.getElementById('sidebarToggleBtn');
        const closeBtn = document.getElementById('sidebarCloseBtn');
        const sb       = document.getElementById('catalogSidebar');
        const ov       = document.getElementById('sidebarOverlay');

        function open()  { sb?.classList.add('is-open'); ov?.classList.add('is-visible'); document.body.style.overflow = 'hidden'; }
        function close() { sb?.classList.remove('is-open'); ov?.classList.remove('is-visible'); document.body.style.overflow = ''; }

        btn?.addEventListener('click', open);
        closeBtn?.addEventListener('click', close);
        ov?.addEventListener('click', close);
    }
    bindSidebarControls();

    function showLoader() { catalogContainer.classList.add('is-loading'); catalogContainer.setAttribute('aria-busy', 'true'); }
    function hideLoader() { catalogContainer.classList.remove('is-loading'); catalogContainer.setAttribute('aria-busy', 'false'); }

    function fetchCatalog(url) {
        showLoader();
        window.history.pushState({}, '', url);
        fetch(url)
            .then(r => r.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nc  = doc.getElementById('catalog-container');
                if(nc) { catalogContainer.innerHTML = nc.innerHTML; bindSidebarControls(); }
                hideLoader();
                catalogContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            })
            .catch(err => { console.error(err); hideLoader(); });
    }

    document.addEventListener('click', function(e) {
        const link = e.target.closest('#catalog-container a');
        if(link && link.href && !link.href.includes('#') && !link.hasAttribute('data-bs-toggle') && !link.href.includes('/ver?')) {
            e.preventDefault();
            fetchCatalog(link.href);
        }
    });

    document.addEventListener('submit', function(e) {
        if(e.target && (e.target.id === 'filterForm' || e.target.id === 'sortFormTop')) {
            e.preventDefault();
            const url = e.target.action + '?' + new URLSearchParams(new FormData(e.target)).toString();
            fetchCatalog(url);
        }
    });

    window.quickAddToCart = function(productId, btn) {
        // Visual feedback on button
        if(btn) {
            btn.disabled = true;
            const orig = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Agregando...';
            setTimeout(() => { btn.disabled = false; btn.innerHTML = orig; }, 2000);
        }

        fetch(`<?=base_url?>storecart/add?id=${productId}&unidades=1&ajax=1`)
            .then(r => r.json())
            .then(data => {
                // Update global badge
                document.querySelectorAll('.nav-utilities .badge, #navCartBadge, #drawerCartCount').forEach(b => {
                    b.innerText = data.count || 0;
                });
                // Pulse animation on cart icon
                document.querySelector('.nav-utilities .bi-cart3')?.closest('a')?.classList.add('cart-badge-pulse');
                setTimeout(() => document.querySelector('.nav-utilities .bi-cart3')?.closest('a')?.classList.remove('cart-badge-pulse'), 1000);

                // Open drawer and refresh items
                const drawerEl = document.getElementById('cartDrawer');
                if(drawerEl) {
                    const bsDrawer = bootstrap.Offcanvas.getOrCreateInstance(drawerEl);
                    bsDrawer.show();
                    // refreshCartDrawer is exposed by _cart_drawer.php
                    if(typeof window.refreshCartDrawer === 'function') {
                        window.refreshCartDrawer();
                    }
                } else {
                    window.location.href = `<?=base_url?>storecart/index`;
                }
            })
            .catch(() => { window.location.href = `<?=base_url?>storeproduct/ver?id=${productId}`; });
    }

    window.toggleFavorite = function(e, productId, btn) {
        if(e) { 
            e.preventDefault(); 
            e.stopPropagation(); 
        }
        if(!btn || btn.disabled) return;
        
        btn.disabled = true; // Prevent multiple clicks while processing
        
        const icon = btn.querySelector('i');
        const wasActive = btn.classList.contains('pcard-icon-btn--active');
        
        // Local toggle for responsiveness
        if(wasActive) {
            btn.classList.remove('pcard-icon-btn--active');
            icon.classList.replace('bi-heart-fill', 'bi-heart');
        } else {
            btn.classList.add('pcard-icon-btn--active');
            icon.classList.replace('bi-heart', 'bi-heart-fill');
        }

        fetch(`<?=base_url?>storefavorite/add?id=${productId}&ajax=1`)
            .then(r => r.json())
            .then(data => {
                if(!data.success) {
                    if(data.error === 'not_logged_in') {
                        // Revert if not logged in and redirect
                        window.location.href = `<?=base_url?>storeuser/login`;
                    } else {
                        // Revert on error
                        if(wasActive) {
                            btn.classList.add('pcard-icon-btn--active');
                            icon.classList.replace('bi-heart', 'bi-heart-fill');
                        } else {
                            btn.classList.remove('pcard-icon-btn--active');
                            icon.classList.replace('bi-heart-fill', 'bi-heart');
                        }
                    }
                } else {
                    // Sync with server state just in case
                    if(data.is_fav) {
                        btn.classList.add('pcard-icon-btn--active');
                        icon.classList.replace('bi-heart', 'bi-heart-fill');
                    } else {
                        btn.classList.remove('pcard-icon-btn--active');
                        icon.classList.replace('bi-heart-fill', 'bi-heart');
                    }
                }
            })
            .catch(() => {
                // Revert on network error
                if(wasActive) {
                    btn.classList.add('pcard-icon-btn--active');
                    icon.classList.replace('bi-heart', 'bi-heart-fill');
                } else {
                    btn.classList.remove('pcard-icon-btn--active');
                    icon.classList.replace('bi-heart-fill', 'bi-heart');
                }
            })
            .finally(() => {
                btn.disabled = false;
            });
    }

    window.applySortOption = function(val) {
        const input = document.getElementById('sortHiddenInput');
        if(input) {
            input.value = val;
            const form = document.getElementById('sortFormTop');
            if(form) form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        }
    }
});
</script>
