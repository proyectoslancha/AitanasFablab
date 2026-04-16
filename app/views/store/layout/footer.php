

    <!-- Professional Corporate Footer -->
    <footer>
        <div class="container-fluid px-4 px-xl-5 relative z-10">
            <div class="row mb-5 justify-content-between">
                
                <!-- Col 1: Brand & About -->
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-25" style="border-width: 2px !important;">
                        <?php 
                        $footer_logo = isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['logo'] ?? '') : ($empresa_data->logo ?? '')) : '';
                        if(!empty($footer_logo)): 
                            $footer_logo_src = (strpos($footer_logo, 'http') === 0) ? $footer_logo : base_url . 'assets/img/logo/' . $footer_logo;
                        ?>
                            <img src="<?= htmlspecialchars($footer_logo_src) ?>" alt="Logo" height="42" class="me-3 bg-white rounded p-1" style="max-width:140px;object-fit:contain;">
                        <?php else: ?>
                            <i class="bi bi-hexagon-fill me-3 fs-3 text-primary"></i>
                        <?php endif; ?>
                        <span class="fs-4 fw-bold text-white"><?= isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['nombre'] ?? 'Aitanas Fablab') : ($empresa_data->nombre_empresa ?? 'Aitanas Fablab')) : 'Aitanas Fablab' ?></span>
                    </div>
                    <?php
                    // Load full config to get social links & footer description
                    $__cfg = new StoreConfig();
                    $__c   = $__cfg->getAll();
                    $fb  = $__c->social_facebook  ?? 'https://www.facebook.com/p/Aitana-61559550771731/';
                    $ig  = $__c->social_instagram ?? 'https://www.instagram.com/aitanas.fablab/';
                    $tt  = $__c->social_tiktok    ?? 'https://www.tiktok.com/@aitanas.fab.lab';
                    $yt  = $__c->social_youtube   ?? 'https://www.youtube.com/@aitanasfablab';
                    $footer_desc = $__c->footer_descripcion ?? 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.';
                    ?>
                    <p class="mb-4 text-muted pe-lg-4 lh-lg">
                        <?= htmlspecialchars($footer_desc) ?>
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <?php if(!empty($fb)): ?><a href="<?= htmlspecialchars($fb) ?>" target="_blank" rel="noopener" title="Facebook" class="btn btn-outline-light rounded-circle text-center p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-facebook fs-6"></i></a><?php endif; ?>
                        <?php if(!empty($ig)): ?><a href="<?= htmlspecialchars($ig) ?>" target="_blank" rel="noopener" title="Instagram" class="btn btn-outline-light rounded-circle text-center p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-instagram fs-6"></i></a><?php endif; ?>
                        <?php if(!empty($tt)): ?><a href="<?= htmlspecialchars($tt) ?>" target="_blank" rel="noopener" title="TikTok" class="btn btn-outline-light rounded-circle text-center p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-tiktok fs-6"></i></a><?php endif; ?>
                        <?php if(!empty($yt)): ?><a href="<?= htmlspecialchars($yt) ?>" target="_blank" rel="noopener" title="YouTube" class="btn btn-outline-light rounded-circle text-center p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-youtube fs-6"></i></a><?php endif; ?>
                    </div>
                </div>

                <!-- Col 2: Services Matrix -->
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h4 class="text-white fw-bold mb-4">Soluciones</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>storecategory/ver?id=1">Fabricación Aditiva</a></li>
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>storecategory/ver?id=2">Maquinado CNC</a></li>
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>storecategory/ver?id=3">Ingeniería CAD</a></li>
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>storeproduct/index">Todo el Catálogo</a></li>
                    </ul>
                </div>

                <!-- Col 3: Company & Portal -->
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h4 class="text-white fw-bold mb-4">Compañía</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>home/projects">Proyectos</a></li>
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>home/blog">Noticias & Blog</a></li>
                        <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-chevron-right text-primary fs-7"></i> <a href="<?=base_url?>storeuser/login">Portal de Cliente</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact -->
                <div class="col-lg-3 col-md-4">
                    <h4 class="text-white fw-bold mb-4">Contacto Global</h4>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-4 d-flex align-items-start gap-3">
                            <i class="bi bi-geo-alt mt-1 text-primary fs-5"></i>
                            <?php 
                            $f_dir = isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['direccion'] ?? '') : ($empresa_data->direccion ?? '')) : '';
                            ?>
                            <span class="text-muted"><?= !empty($f_dir) ? htmlspecialchars($f_dir) : 'Av. Principal 123, Distrito Tecnológico, Lima - Perú' ?></span>
                        </li>
                        <li class="mb-4 d-flex align-items-center gap-3">
                            <i class="bi bi-envelope mt-1 text-primary fs-5"></i>
                            <?php 
                            $f_email = isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['email'] ?? '') : ($empresa_data->email ?? $empresa_data->email_contacto ?? '')) : '';
                            ?>
                            <a href="mailto:<?= htmlspecialchars($f_email ?: 'contacto@aitanasfablab.com') ?>" class="text-muted"><?= htmlspecialchars($f_email ?: 'contacto@aitanasfablab.com') ?></a>
                        </li>
                        <li class="mb-4 d-flex align-items-center gap-3">
                            <i class="bi bi-telephone mt-1 text-primary fs-5"></i>
                            <?php 
                            $f_tel = isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['telefono'] ?? '') : ($empresa_data->telefono ?? '')) : '';
                            ?>
                            <span class="text-white fw-bold fs-5"><?= htmlspecialchars($f_tel ?: '(01) 555-0123') ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="mb-4 border-secondary opacity-25">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start fs-6">
                    &copy; <?= date('Y') ?> <?= isset($empresa_data) ? (is_array($empresa_data) ? ($empresa_data['nombre'] ?? 'Aitanas Fablab') : ($empresa_data->nombre_empresa ?? 'Aitanas Fablab')) : 'Aitanas Fablab' ?>. Todos los derechos reservados.
                </div>
                <div class="col-md-6 text-center text-md-end fs-6 mt-3 mt-md-0">
                    <a href="<?= base_url ?>storecontact/index" class="text-decoration-none me-4">Términos y Condiciones</a>
                    <a href="<?= base_url ?>storecontact/index" class="text-decoration-none">Políticas de Privacidad</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Botón flotante WhatsApp (Solo si está activo en Configuración) -->
    <?php if (($__c->whatsapp_active ?? 'SI') === 'SI'): ?>
    <a href="https://wa.me/<?= isset($empresa_data) ? preg_replace('/[^0-9]/', '', (is_array($empresa_data) ? ($empresa_data['telefono'] ?? '') : ($empresa_data->telefono ?? ''))) : '' ?>" class="whatsapp-btn" target="_blank" title="Soporte B2B WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <?php endif; ?>




<!-- ═══ QUICK VIEW MODAL (Solo si está activo) ═══ -->
<?php if (($__c->quickview_active ?? 'SI') === 'SI'): ?>
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="qvModalLabel" aria-hidden="true">
    <!-- ... modal content ... -->
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:900px;">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <!-- Loading overlay -->
            <div id="qvLoading" class="d-flex align-items-center justify-content-center" style="min-height:360px;">
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <p class="text-muted small">Cargando producto...</p>
                </div>
            </div>
            <!-- Content -->
            <div id="qvContent" class="d-none">
                <button type="button" class="btn-close position-absolute qv-close-btn" data-bs-dismiss="modal" aria-label="Cerrar" style="top:14px;right:14px;z-index:10;background-color:rgba(0,0,0,.08);border-radius:50%;padding:8px;"></button>
                <div class="row g-0" style="min-height:520px;">
                    <div class="col-auto d-none d-md-flex flex-column gap-2 p-2 border-end bg-light" style="width:96px;" id="qvThumbs"></div>
                    <div class="col d-flex align-items-center justify-content-center p-3 bg-light position-relative">
                        <span id="qvOfertaBadge" class="d-none position-absolute badge bg-danger rounded-pill px-2 py-1" style="top:14px;left:14px;font-size:.72rem;"><i class="bi bi-lightning-charge-fill me-1"></i>Oferta</span>
                        <img id="qvMainImg" src="" alt="Producto" class="img-fluid qv-main-image" style="max-height:300px;object-fit:contain;transition:opacity .2s;">
                    </div>
                    <div class="d-flex flex-column p-4 border-start" style="width:280px;min-width:280px;flex:0 0 auto;">
                        <h5 id="qvNombre" class="fw-bold mb-1 text-dark lh-sm" style="font-size:1rem;"></h5>
                        <div class="mb-3" id="qvStockWrap"><span id="qvStock" class="badge rounded-pill px-2 py-1" style="font-size:.72rem;"></span></div>
                        <div class="qv-price-block mb-3"><span id="qvPrecio" class="qv-price fw-bold"></span></div>
                        <div id="qvTallasWrap" class="mb-4 d-none">
                            <p class="fw-semibold text-muted mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;"><i class="bi bi-tag me-1"></i>Variante: <span id="qvTallaActiva" class="text-dark"></span></p>
                            <div id="qvTallas" class="d-flex flex-wrap gap-2"></div>
                        </div>
                        <p id="qvDesc" class="text-muted small mb-4 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"></p>
                        <div class="d-flex flex-column gap-2 mt-auto">
                            <button id="qvBtnAdd" type="button" class="btn btn-primary fw-semibold rounded-pill py-2 w-100" style="font-size:.95rem;"><i class="bi bi-cart-plus me-2"></i>Agregar al carrito</button>
                            <div class="d-flex gap-2">
                                <a id="qvBtnDetail" href="#" class="btn btn-light border fw-semibold rounded-pill py-2 flex-grow-1" style="font-size:.85rem;"><i class="bi bi-eye me-1"></i>Ver producto completo</a>
                                <?php if (($__c->module_eco_favoritos ?? '1') == '1'): ?>
                                <a id="qvBtnFav" href="#" class="btn btn-light border rounded-pill px-3 py-2" title="Agregar a favoritos"><i class="bi bi-heart"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (($__c->quickview_active ?? 'SI') === 'SI'): ?>
<script>
(function() {
    var _qvProductId = null;
    var _qvTallaSeleccionada = null;

    window.openQuickView = function(productId) {
        _qvProductId = productId;
        _qvTallaSeleccionada = null;

        var modalEl = document.getElementById('quickViewModal');
        if(!modalEl) return;

        // Reset state
        document.getElementById('qvLoading').classList.remove('d-none');
        document.getElementById('qvContent').classList.add('d-none');

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        fetch('<?=base_url?>storeapi/getProductJson?id=' + productId)
            .then(function(r) { return r.json(); })
            .then(function(d) {
                if(!d.success) return;
                renderQuickView(d);
            })
            .catch(function() {
                document.getElementById('qvLoading').innerHTML =
                    '<p class="text-muted p-4">No se pudo cargar el producto.</p>';
            });
    };

    function renderQuickView(d) {
        // Imagen principal
        document.getElementById('qvMainImg').src = d.imagenes[0] || d.imagen;

        // Thumbnails
        var thumbsEl = document.getElementById('qvThumbs');
        thumbsEl.innerHTML = '';
        d.imagenes.forEach(function(src, i) {
            var t = document.createElement('div');
            t.className = 'qv-thumb' + (i === 0 ? ' qv-thumb--active' : '');
            t.innerHTML = '<img src="' + src + '" alt="img">';
            t.addEventListener('click', function() {
                document.getElementById('qvMainImg').style.opacity = '0';
                setTimeout(function() {
                    document.getElementById('qvMainImg').src = src;
                    document.getElementById('qvMainImg').style.opacity = '1';
                }, 150);
                document.querySelectorAll('.qv-thumb').forEach(function(el) { el.classList.remove('qv-thumb--active'); });
                t.classList.add('qv-thumb--active');
            });
            thumbsEl.appendChild(t);
        });

        // Info
        document.getElementById('qvNombre').textContent = d.nombre;
        document.getElementById('qvPrecio').textContent = d.precio_formatted;
        document.getElementById('qvDesc').textContent = d.descripcion || '';
        document.getElementById('qvBtnDetail').href = d.url;
        document.getElementById('qvBtnFav').href = '<?=base_url?>storefavorite/add?id=' + d.id;

        // Oferta badge
        var ofBadge = document.getElementById('qvOfertaBadge');
        if(d.oferta) ofBadge.classList.remove('d-none');
        else ofBadge.classList.add('d-none');

        // Stock badge
        var stockEl = document.getElementById('qvStock');
        if(d.stock > 0) {
            stockEl.textContent = d.stock + ' en stock';
            stockEl.style.background = '#dcfce7';
            stockEl.style.color = '#16a34a';
        } else {
            stockEl.textContent = 'Agotado';
            stockEl.style.background = '#fee2e2';
            stockEl.style.color = '#dc2626';
        }

        // Tallas
        var tallasWrap = document.getElementById('qvTallasWrap');
        var tallasEl   = document.getElementById('qvTallas');
        tallasEl.innerHTML = '';
        if(d.tallas && d.tallas.length > 0) {
            tallasWrap.classList.remove('d-none');
            d.tallas.forEach(function(t) {
                var chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'qv-variant-chip' + (t.stock <= 0 ? ' qv-variant-chip--out' : '');
                chip.textContent = t.talla;
                chip.disabled = t.stock <= 0;
                chip.dataset.talla = t.talla;
                chip.addEventListener('click', function() {
                    document.querySelectorAll('.qv-variant-chip').forEach(function(c) { c.classList.remove('qv-variant-chip--active'); });
                    chip.classList.add('qv-variant-chip--active');
                    _qvTallaSeleccionada = t.talla;
                    document.getElementById('qvTallaActiva').textContent = t.talla;
                });
                tallasEl.appendChild(chip);
            });
            // Auto-select first available
            var first = tallasEl.querySelector('.qv-variant-chip:not(.qv-variant-chip--out)');
            if(first) { first.click(); }
        } else {
            tallasWrap.classList.add('d-none');
        }

        // Add to cart button
        var addBtn = document.getElementById('qvBtnAdd');
        addBtn.onclick = function() {
            if(d.stock <= 0) return;
            addBtn.disabled = true;
            var origHtml = addBtn.innerHTML;
            addBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Agregando...';

            var url = '<?=base_url?>storecart/add?id=' + d.id + '&ajax=1';
            if(_qvTallaSeleccionada) url += '&talla=' + encodeURIComponent(_qvTallaSeleccionada);

            fetch(url)
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    addBtn.innerHTML = '<i class="bi bi-check-lg me-2"></i>¡Agregado!';
                    addBtn.classList.replace('btn-primary', 'btn-success');
                    // Update badge
                    document.querySelectorAll('.nav-utilities .badge, #navCartBadge, #drawerCartCount').forEach(function(b) {
                        b.textContent = res.count || 0;
                    });
                    // Open drawer
                    var drawerEl = document.getElementById('cartDrawer');
                    if(drawerEl) {
                        bootstrap.Offcanvas.getOrCreateInstance(drawerEl).show();
                        if(typeof window.refreshCartDrawer === 'function') window.refreshCartDrawer();
                    }
                    // Close modal after short delay
                    setTimeout(function() {
                        bootstrap.Modal.getInstance(document.getElementById('quickViewModal')).hide();
                        addBtn.disabled = false;
                        addBtn.innerHTML = origHtml;
                        addBtn.classList.replace('btn-success', 'btn-primary');
                    }, 1200);
                })
                .catch(function() {
                    addBtn.disabled = false;
                    addBtn.innerHTML = origHtml;
                });
        };

        // Show content
        document.getElementById('qvLoading').classList.add('d-none');
        document.getElementById('qvContent').classList.remove('d-none');
    }
})();
</script>
<?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>