<?php
    // 1. Initial configuration load
    $__cfg = new StoreConfig();
    $__c   = $__cfg->getAll();
    $empresa_data = $__c; // StoreConfig returns an object of all settings

    // 2. Set page title using object notation
    $nombre_sitio = $empresa_data->nombre_empresa ?? $empresa_data->nombre ?? 'Aitanas Fablab';
    $page_title = $pro->nombre . " - " . $nombre_sitio;

    require_once '../app/views/store/layout/header.php'; 
?>
<?php if(isset($pro)): ?>

<!-- ═══════════════════════════════════════════════════
     PRODUCT DETAIL PAGE — AliExpress Layout Style
     Palette: --core-primary #0A0F1C | --core-secondary #2563EB
     ═══════════════════════════════════════════════════ -->
<div class="pdp-ae-wrap">

    <!-- Breadcrumb -->
    <nav class="pdp-ae-breadcrumb" aria-label="breadcrumb">
        <a href="<?=base_url?>"><i class="bi bi-house-door-fill"></i> Inicio</a>
        <i class="bi bi-chevron-right"></i>
        <a href="<?=base_url?>storeproduct/index">Catálogo</a>
        <i class="bi bi-chevron-right"></i>
        <span><?=htmlspecialchars($pro->nombre)?></span>
    </nav>

    <!-- ═══ HERO ZONE ═══ -->
    <div class="pdp-ae-hero">

        <!-- COL 1: Thumbnails (vertical strip) -->
        <div class="pdp-ae-thumbs" id="aeThumbs">
            <button class="pdp-ae-thumb is-active" onclick="aeChangeImg(this,'<?=Utils::showImage($pro->imagen)?>')">
                <img src="<?=Utils::showImage($pro->imagen)?>" alt="Principal">
            </button>
            <?php if(isset($galeria) && is_object($galeria)): ?>
                <?php while($img = $galeria->fetch_object()): ?>
                    <button class="pdp-ae-thumb" onclick="aeChangeImg(this,'<?=Utils::showImage('gallery/'.$img->imagen)?>')">
                        <img src="<?=Utils::showImage('gallery/'.$img->imagen)?>" alt="Galería">
                    </button>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- COL 2: Main Image -->
        <div class="pdp-ae-main-img-wrap">
            <?php if($pro->oferta == 'SI'): ?>
                <span class="pdp-ae-offer-badge"><i class="bi bi-lightning-charge-fill me-1"></i>Oferta</span>
            <?php endif; ?>
            <img id="aeMainImg" src="<?=Utils::showImage($pro->imagen)?>" alt="<?=htmlspecialchars($pro->nombre)?>" class="pdp-ae-main-img">
            <div class="pdp-ae-zoom-hint"><i class="bi bi-zoom-in"></i></div>
        </div>

        <!-- COL 3: Product Info -->
        <div class="pdp-ae-info">

            <!-- Title -->
            <h1 class="pdp-ae-title"><?=htmlspecialchars($pro->nombre)?></h1>

            <!-- Stars + sold count -->
            <div class="pdp-ae-meta">
                <?php if(Utils::isModuleActive('module_eco_reviews')): ?>
                    <?php
                        $media = 0;
                        if ($stats_valoracion && is_object($stats_valoracion)) {
                            $media = round((float)($stats_valoracion->media ?? 0));
                        }
                        for($i=1;$i<=5;$i++){
                            echo ($i<=$media)
                                ? '<i class="bi bi-star-fill"></i>'
                                : '<i class="bi bi-star"></i>';
                        }
                    ?>
                </div>
                <?php if(isset($opiniones) && is_object($opiniones)): ?>
                <span class="pdp-ae-count"><?=$opiniones->num_rows?> reseña<?=$opiniones->num_rows!=1?'s':''?></span>
                <?php endif; ?>
                <?php endif; ?>
                <?php if($pro->stock > 0): ?>
                <span class="pdp-ae-stock-pill"><i class="bi bi-check-circle-fill me-1"></i><?=$pro->stock?> disponibles</span>
                <?php else: ?>
                <span class="pdp-ae-stock-pill pdp-ae-stock-pill--out"><i class="bi bi-x-circle-fill me-1"></i>Agotado</span>
                <?php endif; ?>
            </div>

            <!-- Price -->
            <div class="pdp-ae-price-block">
                <span class="pdp-ae-price" id="aePriceDisplay"><?=Utils::formatPrice($pro->precio)?></span>
            </div>

            <div class="pdp-ae-divider"></div>

            <?php if($pro->stock > 0): ?>
            <form action="<?=base_url?>storecart/add" method="POST" id="aeCartForm">
    <?= Utils::csrfField(); ?>
                <input type="hidden" name="producto_id" value="<?=$pro->id?>">

                <!-- Variant chips -->
                <?php
                    $mostrar_chips = true;
                    if(isset($stocks_tallas) && count($stocks_tallas)==1 && isset($stocks_tallas['Única'])){
                        $mostrar_chips = false;
                    }
                ?>
                <?php if($mostrar_chips && !empty($stocks_tallas)): ?>
                <div class="pdp-ae-variants">
                    <p class="pdp-ae-variant-label">
                        <i class="bi bi-tag me-1"></i>Variante:
                        <strong id="aeTallaActiva">— selecciona —</strong>
                    </p>
                    <div class="pdp-ae-chips" id="aeChips">
                        <?php foreach($stocks_tallas as $talla => $data): ?>
                            <button type="button"
                                class="pdp-ae-chip <?= $data['stock']<=0 ? 'pdp-ae-chip--out' : '' ?>"
                                data-talla="<?=$talla?>"
                                data-price="<?=Utils::formatPrice($data['precio'])?>"
                                data-stock="<?=$data['stock']?>"
                                <?= $data['stock']<=0 ? 'disabled' : '' ?>
                                onclick="aeSelectTalla(this)">
                                <?=$talla?>
                                <?php if($data['stock']<=0): ?><span class="pdp-ae-chip-out">Agotado</span><?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <input type="hidden" name="talla" id="aeTallaInput" value="">
                <?php else: ?>
                <input type="hidden" name="talla" value="Única">
                <?php endif; ?>

                <!-- CTAs -->
                <div class="pdp-ae-ctas">
                    <button type="submit" id="aeAddBtn" class="pdp-ae-btn-add">
                        <i class="bi bi-cart-plus me-2"></i>
                        <span id="aeAddBtnText">Agregar al carrito</span>
                    </button>
                    <?php if (($__c->module_eco_favoritos ?? '1') == '1'): ?>
                    <?php
                        $is_fav   = (isset($favoritos_ids) && in_array($pro->id, $favoritos_ids));
                        $icon_fav = $is_fav ? 'bi-heart-fill' : 'bi-heart';
                        $title_fav = $is_fav ? 'Quitar de favoritos' : 'Añadir a favoritos';
                    ?>
                    <a href="<?=base_url?>storefavorite/add?id=<?=$pro->id?>"
                       class="pdp-ae-btn-fav <?= $is_fav ? 'is-fav' : '' ?>"
                       title="<?=$title_fav?>">
                        <i class="bi <?=$icon_fav?>"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </form>

            <?php else: ?>
            <!-- Out of stock -->
            <div class="pdp-ae-oos">
                <i class="bi bi-slash-circle fs-2 mb-2 d-block text-danger"></i>
                <strong>Agotado Temporalmente</strong>
                <p class="text-muted small mt-1">Pronto estará disponible de nuevo.</p>
                <a href="<?=base_url?>storeproduct/index" class="btn btn-outline-primary btn-sm rounded-pill mt-2">
                    <i class="bi bi-arrow-left me-1"></i>Volver al catálogo
                </a>
            </div>
            <?php endif; ?>

        </div><!-- /.pdp-ae-info -->

        <!-- COL 4: Trust / Shipping Panel -->
        <div class="pdp-ae-trust-panel">
            <div class="pdp-ae-trust-card">
                <div class="pdp-ae-trust-item">
                    <i class="bi bi-truck-front-fill"></i>
                    <div>
                        <strong>Envío a todo el país</strong>
                        <small>Entrega estimada en 3-7 días</small>
                    </div>
                </div>
                <div class="pdp-ae-trust-item">
                    <i class="bi bi-shield-check-fill"></i>
                    <div>
                        <strong>Pago 100% Seguro</strong>
                        <small>Tus datos están protegidos</small>
                    </div>
                </div>
                <div class="pdp-ae-trust-item">
                    <i class="bi bi-arrow-repeat"></i>
                    <div>
                        <strong>Devolución Fácil</strong>
                        <small>Política de 30 días</small>
                    </div>
                </div>
                <div class="pdp-ae-trust-item">
                    <i class="bi bi-headset"></i>
                    <div>
                        <strong>Soporte Dedicado</strong>
                        <small>Escríbenos por WhatsApp</small>
                    </div>
                </div>
            </div>

            <!-- Comprados juntos -->
            <?php if (($__c->cross_sell_active ?? 'SI') === 'SI'): ?>
            <?php
                require_once '../app/core/Database.php';
                $_xs_conn = (new Database())->getConnection();
                $_xs_stmt = $_xs_conn->prepare(
                    "SELECT p.id, p.nombre, p.imagen, p.precio_venta as precio
                     FROM productos p
                     WHERE p.activo=1 AND p.categoria_id=? AND p.id!=?
                     ORDER BY RAND() LIMIT 2"
                );
                $_xs_stmt->execute([$pro->categoria_id, $pro->id]);
                $_xs_items = $_xs_stmt->fetchAll(PDO::FETCH_OBJ);
                if(!empty($_xs_items)):
            ?>
            <div class="pdp-ae-xsell mt-3">
                <p class="pdp-ae-xsell-title"><i class="bi bi-bag-heart-fill me-1"></i>Frecuentemente juntos</p>
                <?php foreach($_xs_items as $xs): ?>
                <div class="pdp-ae-xsell-item">
                    <a href="<?=base_url?>storeproduct/ver?id=<?=$xs->id?>">
                        <img src="<?=Utils::showImage($xs->imagen)?>" alt="<?=htmlspecialchars($xs->nombre)?>">
                    </a>
                    <div class="pdp-ae-xsell-body">
                        <a href="<?=base_url?>storeproduct/ver?id=<?=$xs->id?>" class="pdp-ae-xsell-name"><?=htmlspecialchars($xs->nombre)?></a>
                        <span class="pdp-ae-xsell-price"><?=Utils::formatPrice($xs->precio)?></span>
                    </div>
                    <form action="<?=base_url?>storecart/add" method="POST" class="xs-form">
    <?= Utils::csrfField(); ?>
                        <input type="hidden" name="producto_id" value="<?=$xs->id?>">
                        <input type="hidden" name="talla" value="Única">
                        <input type="hidden" name="unidades" value="1">
                        <button type="submit" class="pdp-ae-xsell-btn" title="Añadir">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div><!-- /.pdp-ae-trust-panel -->

    </div><!-- /.pdp-ae-hero -->

    <!-- ═══ TABS NAV ═══ -->
    <nav class="pdp-ae-tabs-nav" id="pdpTabsNav">
        <?php if(Utils::isModuleActive('module_eco_reviews')): ?>
        <a href="#tab-resenas" class="pdp-ae-tab is-active" data-tab="tab-resenas">
            <i class="bi bi-chat-square-text me-1"></i>Reseñas
        </a>
        <?php endif; ?>
        <a href="#tab-descripcion" class="pdp-ae-tab <?= !Utils::isModuleActive('module_eco_reviews') ? 'is-active' : '' ?>" data-tab="tab-descripcion">
            <i class="bi bi-file-text me-1"></i>Descripción
        </a>
        <?php if (is_object($relacionados) && $relacionados->num_rows > 0 && ($__c->recomienda_active ?? 'SI') === 'SI'): ?>
        <a href="#tab-similares" class="pdp-ae-tab" data-tab="tab-similares">
            <i class="bi bi-grid me-1"></i>Artículos similares
        </a>
        <?php endif; ?>
        <?php if(is_object($productos_historial) && $productos_historial->num_rows > 0 && ($__c->historial_active ?? 'SI') === 'SI'): ?>
        <a href="#tab-historial" class="pdp-ae-tab" data-tab="tab-historial">
            <i class="bi bi-clock-history me-1"></i>Vistos recientemente
        </a>
        <?php endif; ?>
    </nav>

    <?php if(Utils::isModuleActive('module_eco_reviews')): ?>
    <!-- ═══ TAB: Reseñas ═══ -->
    <section class="pdp-ae-tab-section is-active" id="tab-resenas">
        <div class="pdp-ae-reviews-grid">
            <!-- List -->
            <div class="pdp-ae-reviews-list">
                <?php if(isset($opiniones) && is_object($opiniones) && $opiniones->num_rows > 0): ?>
                    <?php while($op = $opiniones->fetch_object()): ?>
                    <article class="pdp-ae-review-card">
                        <div class="pdp-ae-review-header">
                            <img src="<?= $op->imagen ? base_url.'assets/img/users/'.$op->imagen : base_url.'assets/img/logo/logo.png' ?>"
                                 alt="<?=$op->nombre?>" class="pdp-ae-review-avatar">
                            <div class="flex-grow-1">
                                <strong class="d-block"><?=$op->nombre?></strong>
                                <span class="pdp-ae-verified"><i class="bi bi-patch-check-fill me-1"></i>Compra Verificada</span>
                            </div>
                            <div class="text-end">
                                <div class="pdp-ae-stars pdp-ae-stars--sm">
                                    <?php for($i=1;$i<=5;$i++){ echo ($i<=$op->nota)?'<i class="bi bi-star-fill"></i>':'<i class="bi bi-star"></i>'; } ?>
                                </div>
                                <time class="text-muted" style="font-size:.75rem;"><?=$op->fecha?></time>
                            </div>
                        </div>
                        <blockquote class="pdp-ae-review-body">"<?=$op->comentario?>"</blockquote>
                    </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="pdp-ae-empty-reviews">
                        <i class="bi bi-chat-square-dots fs-1 text-muted mb-2 d-block"></i>
                        <h5>Aún no hay reseñas</h5>
                        <p class="text-muted">Sé el primero en compartir tu experiencia.</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Form -->
            <div class="pdp-ae-review-form">
                <h5 class="mb-3 fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i>Deja tu reseña</h5>
                <?php
                    $draft_nota    = $_SESSION['temp_review']['nota']       ?? null;
                    $draft_comment = $_SESSION['temp_review']['comentario'] ?? '';
                ?>
                <form action="<?=base_url?>storereview/save" method="POST">
    <?= Utils::csrfField(); ?>
                    <input type="hidden" name="producto_id" value="<?=$pro->id?>">
                    <label class="pdp-ae-form-label">Calificación</label>
                    <div class="pdp-ae-star-input" style="direction:rtl;">
                        <?php for($s=5;$s>=1;$s--): ?>
                            <input type="radio" id="star<?=$s?>" name="nota" value="<?=$s?>" <?=($draft_nota==$s)?'checked':''?>>
                            <label for="star<?=$s?>" title="<?=$s?> estrella<?=$s>1?'s':''?>">★</label>
                        <?php endfor; ?>
                    </div>
                    <label class="pdp-ae-form-label mt-3">Tu comentario</label>
                    <textarea name="comentario" class="pdp-ae-textarea" placeholder="Cuéntanos tu experiencia..." required><?=htmlspecialchars($draft_comment)?></textarea>
                    <button type="submit" class="pdp-ae-btn-review">
                        <i class="bi bi-send-fill me-2"></i>Publicar reseña
                    </button>
                </form>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ═══ TAB: Descripción ═══ -->
    <section class="pdp-ae-tab-section <?= !Utils::isModuleActive('module_eco_reviews') ? 'is-active' : '' ?>" id="tab-descripcion">
        <div class="pdp-ae-desc-body">
            <?php if(!empty($pro->descripcion)): ?>
                <p><?=nl2br(htmlspecialchars($pro->descripcion))?></p>
            <?php else: ?>
                <p class="text-muted">No hay descripción disponible para este producto.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php if (is_object($relacionados) && $relacionados->num_rows > 0 && ($__c->recomienda_active ?? 'SI') === 'SI'): ?>
    <!-- ═══ TAB: Artículos similares (Recomendados) ═══ -->
    <section class="pdp-ae-tab-section" id="tab-similares">
        <div class="pdp-ae-related-grid">
            <?php
                $counter = 0;
                while($rel = $relacionados->fetch_object()):
                    if($rel->id == $pro->id) continue;
                    if($counter >= 6) break;
                    $counter++;
            ?>
            <div class="pdp-ae-rel-card <?= $rel->stock==0 ? 'is-soldout' : '' ?>">
                <div class="pdp-ae-rel-img">
                    <?php if($rel->stock <= 0): ?>
                        <span class="pdp-ae-soldout-label">Agotado</span>
                    <?php endif; ?>
                    <a href="<?=base_url?>storeproduct/ver?id=<?=$rel->id?>">
                        <img src="<?=Utils::showImage($rel->imagen)?>" alt="<?=htmlspecialchars($rel->nombre)?>" loading="lazy">
                    </a>
                    <?php if($rel->stock > 0 && ($__c->quickview_active ?? 'SI') === 'SI'): ?>
                    <div class="pdp-ae-rel-hover">
                        <button type="button" class="pdp-ae-rel-quickv" onclick="openQuickView(<?=$rel->id?>)">
                            <i class="bi bi-eye me-1"></i>Vista rápida
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="pdp-ae-rel-body">
                    <a href="<?=base_url?>storeproduct/ver?id=<?=$rel->id?>" class="pdp-ae-rel-name"><?=htmlspecialchars($rel->nombre)?></a>
                    <div class="pdp-ae-rel-price"><?=Utils::formatPrice($rel->precio)?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- ═══ TAB: Historial ═══ -->
    <?php if(is_object($productos_historial) && $productos_historial->num_rows > 0 && ($__c->historial_active ?? 'SI') === 'SI'): ?>
    <section class="pdp-ae-tab-section" id="tab-historial">
        <div class="pdp-ae-history-scroll">
            <?php while($hist = $productos_historial->fetch_object()): ?>
            <a href="<?=base_url?>storeproduct/ver?id=<?=$hist->id?>" class="pdp-ae-history-item">
                <img src="<?=Utils::showImage($hist->imagen)?>" alt="<?=htmlspecialchars($hist->nombre)?>" loading="lazy">
                <span class="pdp-ae-history-name"><?=htmlspecialchars($hist->nombre)?></span>
                <span class="pdp-ae-history-price"><?=Utils::formatPrice($hist->precio)?></span>
            </a>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

</div><!-- /.pdp-ae-wrap -->

<?php else: ?>
<!-- Product Not Found -->
<div class="pdp-ae-wrap text-center py-5">
    <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
    <h2 class="fw-bold">Producto no encontrado</h2>
    <p class="text-muted mb-4">El producto que buscas ya no existe o fue retirado del catálogo.</p>
    <a href="<?=base_url?>storeproduct/index" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-arrow-left me-2"></i>Volver al catálogo
    </a>
</div>
<?php endif; ?>

<script>
/* ── Gallery ── */
function aeChangeImg(el, src) {
    var img = document.getElementById('aeMainImg');
    img.style.opacity = 0;
    setTimeout(function(){ img.src = src; img.style.opacity = 1; }, 200);
    document.querySelectorAll('.pdp-ae-thumb').forEach(function(b){ b.classList.remove('is-active'); });
    el.classList.add('is-active');
}

/* ── Variant chips ── */
function aeSelectTalla(el) {
    document.querySelectorAll('.pdp-ae-chip').forEach(function(c){ c.classList.remove('is-active'); });
    el.classList.add('is-active');
    document.getElementById('aeTallaInput') && (document.getElementById('aeTallaInput').value = el.dataset.talla);
    document.getElementById('aeTallaActiva') && (document.getElementById('aeTallaActiva').textContent = el.dataset.talla);
    if(el.dataset.price) document.getElementById('aePriceDisplay').textContent = el.dataset.price;
}

/* ── Add to cart AJAX ── */
document.addEventListener('DOMContentLoaded', function(){
    var form = document.getElementById('aeCartForm');
    if(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            var btn  = document.getElementById('aeAddBtn');
            var text = document.getElementById('aeAddBtnText');
            btn.disabled = true;
            text.textContent = 'Agregando...';
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + text.textContent;

            var fd = new FormData(form);
            fd.append('ajax','1');

            fetch('<?=base_url?>storecart/add', { method:'POST', body:fd })
                .then(function(r){ return r.json().catch(function(){ return {}; }); })
                .then(function(res){
                    btn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>¡Agregado!';
                    btn.classList.add('pdp-ae-btn-add--done');
                    document.querySelectorAll('.nav-utilities .badge, #navCartBadge, #drawerCartCount').forEach(function(b){
                        b.textContent = res.count || 0;
                    });
                    var drawer = document.getElementById('cartDrawer');
                    if(drawer){
                        bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
                        if(typeof window.refreshCartDrawer==='function') window.refreshCartDrawer();
                    }
                    setTimeout(function(){
                        btn.disabled = false;
                        btn.classList.remove('pdp-ae-btn-add--done');
                        btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i><span id="aeAddBtnText">Agregar al carrito</span>';
                    }, 2000);
                })
                .catch(function(){
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i><span id="aeAddBtnText">Agregar al carrito</span>';
                });
        });

        /* Cross-sell forms */
        document.querySelectorAll('.xs-form').forEach(function(xf){
            xf.addEventListener('submit', function(e){
                e.preventDefault();
                var xb = xf.querySelector('button');
                xb.disabled = true; xb.innerHTML = '<i class="bi bi-check-lg"></i>';
                fetch(xf.action, {method:'POST', body: new FormData(xf), redirect:'follow'})
                    .then(function(){ setTimeout(function(){ xb.disabled=false; xb.innerHTML='<i class="bi bi-plus-lg"></i>'; },800); })
                    .catch(function(){ xb.disabled=false; xb.innerHTML='<i class="bi bi-plus-lg"></i>'; });
            });
        });
    }

    /* ── Tabs ── */
    document.querySelectorAll('.pdp-ae-tab').forEach(function(tab){
        tab.addEventListener('click', function(e){
            e.preventDefault();
            var target = tab.dataset.tab;
            document.querySelectorAll('.pdp-ae-tab').forEach(function(t){ t.classList.remove('is-active'); });
            document.querySelectorAll('.pdp-ae-tab-section').forEach(function(s){ s.classList.remove('is-active'); });
            tab.classList.add('is-active');
            var sect = document.getElementById(target);
            if(sect) sect.classList.add('is-active');
            /* Smooth scroll to tabs nav */
            document.getElementById('pdpTabsNav').scrollIntoView({behavior:'smooth', block:'start'});
        });
    });

    /* ── Sticky tabs on scroll ── */
    var tabsNav = document.getElementById('pdpTabsNav');
    if(tabsNav){
        window.addEventListener('scroll', function(){
            tabsNav.classList.toggle('is-sticky', window.scrollY > 400);
        });
    }
});
</script>
