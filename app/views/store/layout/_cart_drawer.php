<!-- offcanvas Cart Drawer -->
<div class="offcanvas offcanvas-end offcanvas-cart border-0 shadow" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel" style="z-index: 1060; width: 400px; max-width: 100vw;">
    <div class="offcanvas-header bg-white pb-2 px-4 shadow-sm position-relative" style="z-index: 10;">
        <h5 class="offcanvas-title fw-bolder text-dark d-flex align-items-center" id="cartDrawerLabel" style="font-size: 1.1rem;">
            Mi Carrito
            <span class="badge bg-danger rounded-pill ms-2 text-white px-2" id="drawerCartCount" style="font-size: 0.75rem;">0</span>
        </h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body p-0 d-flex flex-column bg-white">
        
        <!-- Top Action Area (AliExpress Style) -->
        <div id="drawerTopActions" class="px-4 py-4 bg-white border-bottom text-center d-none">
            <div class="fs-1 fw-bolder text-dark mb-1" id="drawerSubtotal" style="letter-spacing: -0.5px;">S/ 0.00</div>
            <div id="drawerSubtotalSaved" class="text-danger fw-bold small mb-3">Ahorro activo en tu pedido</div>
            
            <div class="d-flex flex-column gap-2 mt-3">
                <a href="<?=base_url?>storeorder/hacer" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm text-white" style="font-size: 1.05rem;" id="drawerCheckoutBtn">
                    Continuar
                </a>
                <a href="<?=base_url?>storecart/index" class="btn btn-outline-dark w-100 rounded-pill py-2 fw-bold" style="font-size: 1.05rem;" onclick="bootstrap.Offcanvas.getInstance(document.getElementById('cartDrawer')).hide();">
                    Ir a la Cesta
                </a>
            </div>
        </div>

        <!-- Selection Action Bar -->
        <div id="drawerSelectionBar" class="d-none bg-light border-bottom px-4 py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <input type="checkbox" class="custom-checkbox" id="drawerSelectAllChk" onclick="drawerToggleAll(this)" title="Seleccionar todo">
                <span id="drawerSelBadge" class="small fw-semibold text-dark">0 seleccionados</span>
            </div>
            <button onclick="drawerDeleteSelected()" class="btn btn-sm btn-link text-danger text-decoration-none fw-semibold p-0">
                Eliminar
            </button>
        </div>

        <!-- Cart Items Area -->
        <div class="flex-grow-1 overflow-auto p-4 pt-3 custom-scrollbar bg-white" id="drawerCartItems">
            <!-- Loading state -->
            <div class="text-center py-5 text-muted" id="drawerLoadingState">
                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                <p class="small fw-medium mb-0">Cargando carrito...</p>
            </div>
            
            <!-- Empty State -->
            <div id="drawerEmptyState" class="d-none text-center py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-cart-x text-muted opacity-50 display-4 m-0"></i>
                </div>
                <h5 class="fw-bolder text-dark mb-2">Tu carrito está vacío</h5>
                <p class="small text-muted mb-4">Descubre nuestro catálogo y comienza a construir tus proyectos.</p>
                <a href="<?=base_url?>storeproduct/index" class="btn btn-dark rounded-pill px-4 fw-medium btn-sm" onclick="bootstrap.Offcanvas.getInstance(document.getElementById('cartDrawer')).hide();">
                    Explorar Catálogo
                </a>
            </div>

            <!-- Items Container -->
            <div id="drawerItemsContainer" class="d-none">
                
                <!-- AliExpress style banner -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-warning text-dark me-2 border border-warning px-2 py-1 shadow-sm" style="border-radius: 4px; font-weight: 800;">Premium</span>
                        <span class="fw-bolder text-dark" style="font-size: 1.05rem;">Enviado por Aitana's</span>
                    </div>
                    <div class="bg-light rounded-3 p-2 px-3 text-dark fw-bold shadow-sm" style="font-size: 0.85rem; border-left: 3px solid var(--bs-warning);">
                        Envío gratis nuevos compradores
                    </div>
                </div>

                <!-- Products Grid -->
                <div id="drawerItemsGrid" class="row col-gx-2 gy-4"></div>
            </div>
        </div>

    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 4px; }

/* Custom Checkbox (AliExpress style) */
.custom-checkbox {
    width: 24px; height: 24px;
    appearance: none;
    -webkit-appearance: none;
    background-color: rgba(255,255,255,0.8);
    border: 2px solid #e5e7eb;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: all 0.2s;
    backdrop-filter: blur(2px);
}
.custom-checkbox:checked {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white"><path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/></svg>');
    background-size: 80%;
    background-position: center;
    background-repeat: no-repeat;
}
.custom-checkbox:hover {
    border-color: var(--bs-primary);
}

/* Stepper */
.drawer-stepper-btn {
    width: 28px; height: 28px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #495057; background: transparent;
    transition: all 0.2s; border: none; font-weight: bold;
}
.drawer-stepper-btn:hover { background: #e2e8f0; color: #000; }
.drawer-stepper-btn:disabled { opacity: 0.4; cursor: not-allowed; }
</style>

<!-- JS for Drawer Logic -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartDrawerEl = document.getElementById('cartDrawer');
    if(!cartDrawerEl) return;

    // Open drawer on trigger click
    document.body.addEventListener('click', function(e) {
        let trigger = e.target.closest('[data-bs-target="#cartDrawer"]');
        if(trigger && !trigger.hasAttribute('data-bs-toggle')) {
            e.preventDefault();
            const bsOffcanvas = new bootstrap.Offcanvas(cartDrawerEl);
            bsOffcanvas.show();
        }
    });

    // Load cart when drawer opens
    cartDrawerEl.addEventListener('show.bs.offcanvas', function () {
        loadDrawerCart();
    });

    function loadDrawerCart() {
        document.getElementById('drawerLoadingState').classList.remove('d-none');
        document.getElementById('drawerItemsContainer').classList.add('d-none');
        document.getElementById('drawerEmptyState').classList.add('d-none');
        document.getElementById('drawerTopActions').classList.add('d-none');
        hideSelectionBar();

        fetch('<?=base_url?>storecart/getCartJson')
            .then(r => r.json())
            .then(data => {
                document.getElementById('drawerLoadingState').classList.add('d-none');
                document.getElementById('drawerCartCount').innerText = data.count || 0;
                
                // Show raw formatted sum
                document.getElementById('drawerSubtotal').innerText = data.total_formatted || 'S/ 0.00';

                const grid = document.getElementById('drawerItemsGrid');
                grid.innerHTML = '';

                if (!data.items || data.items.length === 0) {
                    document.getElementById('drawerEmptyState').classList.remove('d-none');
                } else {
                    document.getElementById('drawerTopActions').classList.remove('d-none');
                    document.getElementById('drawerItemsContainer').classList.remove('d-none');
                    renderGrid(data.items, grid);
                    attachDrawerEvents(data.items);
                    
                    // Trigger selection calculation right after rendering
                    refreshSelectionBar(data.items);
                }
                updateGlobalCartBadge(data.count || 0);
            })
            .catch(err => {
                console.error('Error:', err);
                document.getElementById('drawerLoadingState').classList.add('d-none');
                document.getElementById('drawerItemsContainer').innerHTML =
                    '<div class="alert alert-warning small">Error al cargar. <a href="<?=base_url?>storecart/index">Ver carrito</a></div>';
                document.getElementById('drawerItemsContainer').classList.remove('d-none');
            });
    }

    // Global tracker for unchecked items to persist state across cart reloads
    window.drawerUncheckedKeys = window.drawerUncheckedKeys || new Set();

    function renderGrid(items, container) {
        let html = '';
        items.forEach((item, index) => {
            let imgSrc = item.producto.imagen;
            if (imgSrc && !imgSrc.startsWith('http')) imgSrc = '<?=base_url?>assets/img/' + imgSrc;
            else if (!imgSrc) imgSrc = '<?=base_url?>assets/img/logo/logo.png';

            let stockText = 'Solo quedan ' + (item.producto.stock || 'pocos');
            let itemKey = (item.producto ? item.producto.id : index) + '-' + (item.talla || '');
            let isChecked = window.drawerUncheckedKeys.has(itemKey) ? '' : 'checked';

            html += `
            <div class="col-6">
                <div class="cart-drawer-item position-relative d-flex flex-column h-100" data-index="${index}" data-precio="${item.precio}" data-unidades="${item.unidades}" style="transition: opacity .2s;">
                    
                    <!-- Imagen Container -->
                    <div class="position-relative bg-light overflow-hidden mb-2 d-flex align-items-center justify-content-center" style="aspect-ratio: 1; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <img src="${imgSrc}" class="img-fluid mix-blend-multiply p-2" style="max-height: 100%; object-fit: contain;">
                        
                        <!-- Checkbox -->
                        <div class="position-absolute" style="top: 6px; left: 6px; z-index: 2;">
                            <input type="checkbox" class="drawer-item-check custom-checkbox m-0" data-index="${index}" data-key="${itemKey}" ${isChecked}>
                        </div>
                        
                        <!-- Stock Badge Overlay -->
                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white text-center" style="font-size: 0.72rem; padding: 4px 0; backdrop-filter: blur(2px);">
                            ${stockText}
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="text-center d-flex flex-column flex-grow-1 px-1">
                        <div class="fw-bolder text-dark mb-2" style="font-size: 1.15rem;">${item.precio_formatted}</div>
                        <!-- Talla/Var si hay -->
                        ${item.talla ? `<div class="small text-muted mb-1 text-truncate">${item.talla}</div>` : ''}
                        
                        <div class="mt-auto d-flex justify-content-center">
                            <div class="d-inline-flex align-items-center justify-content-between p-1" style="background: #f1f5f9; border-radius: 999px; min-width: 90px; height: 34px;">
                                <button class="drawer-qty-btn drawer-stepper-btn fs-5" data-action="down" data-index="${index}">−</button>
                                <span class="qty-val fw-bolder text-dark" style="font-size: 0.95rem;">${item.unidades}</span>
                                <button class="drawer-qty-btn drawer-stepper-btn fs-5" data-action="up" data-index="${index}">+</button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>`;
        });
        container.innerHTML = html;
    }

    function attachDrawerEvents(items) {
        document.querySelectorAll('.drawer-qty-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                updateQty(this.dataset.action, this.dataset.index);
            });
        });

        document.querySelectorAll('.drawer-item-check').forEach(chk => {
            chk.addEventListener('change', function () {
                let key = this.dataset.key;
                if (this.checked) {
                    window.drawerUncheckedKeys.delete(key);
                } else {
                    window.drawerUncheckedKeys.add(key);
                }
                refreshSelectionBar(items);
            });
        });
    }

    function updateQty(action, index) {
        document.querySelectorAll('.drawer-qty-btn, .drawer-item-check').forEach(b => b.disabled = true);
        const card = document.querySelector(`.cart-drawer-item[data-index="${index}"]`);
        if(card) card.style.opacity = '0.5';
        
        fetch(`<?=base_url?>storecart/${action}?index=${index}&ajax=1`)
            .then(r => r.json().catch(() => ({ success: true })))
            .then(() => loadDrawerCart())
            .catch(() => loadDrawerCart());
    }

    function refreshSelectionBar(items) {
        const checked = document.querySelectorAll('.drawer-item-check:checked');
        const bar = document.getElementById('drawerSelectionBar');
        const mainChk = document.getElementById('drawerSelectAllChk');
        const isAll = checked.length === items.length && items.length > 0;
        
        mainChk.checked = isAll;

        if (checked.length === 0) {
            hideSelectionBar();
            // Restore full subtotal
            let total = 0;
            document.querySelectorAll('.cart-drawer-item').forEach(card => {
                total += parseFloat(card.dataset.precio) * parseInt(card.dataset.unidades);
            });
            document.getElementById('drawerSubtotal').innerText = 'S/ ' + total.toFixed(2);
            document.getElementById('drawerSubtotalSaved').innerText = 'Ahorro activo en tu pedido';
            return;
        }

        // Show bar
        bar.classList.remove('d-none');
        document.getElementById('drawerSelBadge').innerText = checked.length +
            (checked.length === 1 ? ' seleccionado' : ' seleccionados');

        // Show subtotal of selected
        let selTotal = 0;
        checked.forEach(chk => {
            const card = chk.closest('.cart-drawer-item');
            selTotal += parseFloat(card.dataset.precio) * parseInt(card.dataset.unidades);
        });
        document.getElementById('drawerSubtotal').innerText = 'S/ ' + selTotal.toFixed(2);
        document.getElementById('drawerSubtotalSaved').innerText = 'Subtotal (solo seleccionados)';
    }

    function hideSelectionBar() {
        const bar = document.getElementById('drawerSelectionBar');
        if (bar) bar.classList.add('d-none');
        document.querySelectorAll('.drawer-item-check').forEach(c => c.checked = false);
        const mainChk = document.getElementById('drawerSelectAllChk');
        if (mainChk) mainChk.checked = false;
    }

    window.drawerToggleAll = function(checkbox) {
        document.querySelectorAll('.drawer-item-check').forEach(c => {
            c.checked = checkbox.checked;
            let key = c.dataset.key;
            if (c.checked) window.drawerUncheckedKeys.delete(key);
            else window.drawerUncheckedKeys.add(key);
        });
        const items = Array.from(document.querySelectorAll('.cart-drawer-item')).map(() => ({}));
        refreshSelectionBar(items);
    };

    window.drawerDeleteSelected = function() {
        const checked = Array.from(document.querySelectorAll('.drawer-item-check:checked'));
        if (!checked.length) return;
        const indexes = checked.map(c => parseInt(c.dataset.index));

        document.querySelectorAll('.drawer-qty-btn, .drawer-item-check').forEach(b => b.disabled = true);

        const fd = new FormData();
        indexes.forEach(i => fd.append('indexes[]', i));

        fetch('<?=base_url?>storecart/deleteSelected', { method: 'POST', body: fd })
            .then(r => r.json().catch(() => ({ success: true })))
            .then(() => loadDrawerCart())
            .catch(() => loadDrawerCart());
    };

    function updateGlobalCartBadge(count) {
        document.querySelectorAll('.nav-utilities .badge, #navCartBadge').forEach(b => {
            b.innerText = count;
        });
    }

    window.refreshCartDrawer = loadDrawerCart;
});
</script>
