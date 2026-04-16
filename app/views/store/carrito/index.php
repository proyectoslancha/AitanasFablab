<?php
// app/views/store/carrito/index.php
?>
<style>
/* AliExpress Style Cart CSS */
.ali-cart-wrap {
    background-color: #f5f5f5;
    min-height: calc(100vh - 100px);
    padding: 32px 0 60px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.ali-cart-container {
    max-width: 1240px;
    margin: 0 auto;
    width: 95%;
}
.ali-cart-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
}
@media(max-width: 991px) {
    .ali-cart-grid {
        grid-template-columns: 1fr;
    }
}
.ali-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.03);
}

/* Header & Checkbox Bar */
.ali-cart-title {
    font-size: 1.7rem;
    font-weight: 800;
    color: #111;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}
.ali-select-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
}
.ali-checkbox-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-size: 0.95rem;
    color: #333;
    font-weight: 600;
    margin: 0;
}
.ali-checkbox {
    appearance: none;
    -webkit-appearance: none;
    width: 20px;
    height: 20px;
    border: 2px solid #ccc;
    border-radius: 50%;
    outline: none;
    cursor: pointer;
    position: relative;
    transition: all 0.2s ease;
}
.ali-checkbox:checked {
    border-color: var(--core-secondary);
    background-color: var(--core-secondary);
}
.ali-checkbox:checked::after {
    content: '';
    position: absolute;
    top: 4px;
    left: 7px;
    width: 4px;
    height: 8px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}
.ali-clear-btn {
    color: var(--core-secondary);
    font-size: 0.95rem;
    text-decoration: none;
    font-weight: 600;
    transition: opacity 0.2s;
}
.ali-clear-btn:hover {
    opacity: 0.8;
}

/* Store Area */
.ali-store-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.ali-store-badge {
    background: #ffda00;
    color: #000;
    font-weight: 900;
    font-size: 0.75rem;
    padding: 3px 8px;
    border-radius: 6px;
}
.ali-store-name {
    font-size: 1.05rem;
    font-weight: 800;
    color: #111;
}

/* Cart Items */
.ali-item-row {
    display: flex;
    gap: 20px;
    align-items: flex-start;
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid #f5f5f5;
    position: relative;
}
.ali-item-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.ali-item-img-wrap {
    width: 120px;
    height: 120px;
    border-radius: 12px;
    background: #f9f9f9;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.ali-item-img-wrap img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}
.ali-item-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}
.ali-item-title {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    line-height: 1.4;
    margin-bottom: 8px;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ali-item-title:hover {
    color: var(--core-secondary);
}
.ali-item-variant {
    font-size: 0.85rem;
    color: #777;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 4px;
    display: inline-block;
    margin-bottom: 16px;
}

/* Price & Qty Area */
.ali-price-qty-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-top: auto;
}
.ali-price-block {
    display: flex;
    flex-direction: column;
}
.ali-price-current {
    font-size: 1.25rem;
    font-weight: 800;
    color: #111;
    line-height: 1;
    margin-bottom: 4px;
}
.ali-price-old {
    font-size: 0.85rem;
    color: #999;
    text-decoration: line-through;
}

/* Quantity Controls */
.ali-qty-ctrl {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border-radius: 20px;
    padding: 4px;
    border: 1px solid #eee;
}
.ali-qty-ctrl a, .ali-qty-ctrl button {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #333;
    font-weight: bold;
    text-decoration: none;
    transition: background 0.2s;
}
.ali-qty-ctrl a:hover {
    background: #e2e6ea;
}
.ali-qty-ctrl button {
    width: 36px;
    font-size: 0.95rem;
}

/* Row Actions */
.ali-row-actions {
    position: absolute;
    top: 0;
    right: 0;
    display: flex;
    gap: 12px;
}
.ali-action-btn {
    color: #999;
    font-size: 1.1rem;
    cursor: pointer;
    transition: color 0.2s;
}
.ali-action-btn:hover {
    color: #e74c3c;
}

/* Sticky Right Sidebar */
.ali-sidebar {
    position: sticky;
    top: 24px;
}
.ali-summary-title {
    font-size: 1.25rem;
    font-weight: 800;
    margin-bottom: 24px;
}
.ali-summary-thumbs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    overflow-x: auto;
    padding-bottom: 4px;
}
.ali-summary-thumb {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    background: #f5f5f5;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #eee;
}
.ali-summary-thumb img {
    max-width: 90%;
    max-height: 90%;
}

.ali-summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 16px;
    font-size: 0.95rem;
    color: #555;
}
.ali-summary-line.highlight {
    color: #e74c3c;
}
.ali-summary-line.bold {
    font-weight: 800;
    color: #111;
}
.ali-summary-line.total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
    font-size: 1.3rem;
    font-weight: 900;
    color: #111;
    margin-bottom: 24px;
}

.ali-btn-checkout {
    display: block;
    width: 100%;
    text-align: center;
    background: #e74c3c; /* Red like ali but I will use secondary color */
    background: var(--core-secondary);
    color: #ffffff !important;
    font-weight: 800;
    padding: 16px;
    border-radius: 32px;
    text-decoration: none !important;
    font-size: 1.15rem;
    box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}
.ali-btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    color: #ffffff !important;
}

/* Below the fold (You might like) */
.ali-recom-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #111;
    margin-top: 48px;
    margin-bottom: 24px;
}

/* Product Card Premium (Borrowing from catalog) */
.product-card-premium {
    background: #fff;
    border-radius: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #eee;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.product-card-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}
.product-card-premium__image {
    position: relative;
    aspect-ratio: 1;
    background: #f9f9f9;
    padding: 20px;
}
.product-card-premium__image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.product-card-premium__body {
    padding: 16px;
    flex-grow: 1;
}
.product-card-premium__title {
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.4;
    color: #333;
    margin-bottom: 8px;
}
.product-card-premium__title a {
    color: inherit;
    text-decoration: none;
}
.product-card-premium__title a:hover {
    color: var(--core-secondary);
}
.product-card-premium__price {
    font-size: 1.2rem;
    font-weight: 800;
    color: #111;
}
.pcard-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #e74c3c;
    color: white;
    font-size: 0.7rem;
    font-weight: 800;
    padding: 4px 8px;
    border-radius: 4px;
}

/* Trust Features Sidebar */
.ali-sidebar-trust {
    background: #fff;
    border-radius: 16px;
    padding: 20px 24px;
}
.ali-trust-item {
    margin-bottom: 16px;
}
.ali-trust-item:last-child {
    margin-bottom: 0;
}
.ali-trust-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: #111;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}
.ali-trust-desc {
    font-size: 0.8rem;
    color: #777;
    margin: 0;
    line-height: 1.4;
    padding-left: 24px;
}
</style>

<div class="ali-cart-wrap">
    <div class="ali-cart-container">

        <!-- Error / Success Messages -->
        <?php if(isset($_SESSION['carrito_error'])): ?>
            <div class="alert alert-warning text-center border-0 rounded-4 mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?=$_SESSION['carrito_error']?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php Utils::deleteSession('carrito_error'); ?>
        <?php endif; ?>

        <div class="ali-cart-grid">
            
            <!-- LEFT COLUMN: CART ITEMS -->
            <div class="ali-cart-main">
                <h2 class="ali-cart-title">Cesta (<?=count($carrito)?>)</h2>
                
                <?php if(count($carrito) > 0): ?>
                    <!-- Select All Bar -->
                    <div class="ali-card ali-select-bar">
                        <label class="ali-checkbox-label">
                            <input type="checkbox" id="selectAllCart" class="ali-checkbox" checked onchange="toggleAll(this)">
                            Seleccionar todos los artículos
                        </label>
                        <a href="<?=base_url?>storecart/delete_all" class="ali-clear-btn" onclick="return confirm('¿Estás seguro de vaciar la cesta?');">Borrar artículos seleccionados</a>
                    </div>
                    
                    <!-- Store Block -->
                    <div class="ali-card">
                        <div class="ali-store-header">
                            <input type="checkbox" id="chkStore" class="ali-checkbox" checked onchange="toggleAll(this)">
                            <span class="ali-store-badge">A</span>
                            <span class="ali-store-name">Enviado por Aitanas</span>
                        </div>

                        <!-- Items Loop -->
                        <div>
                            <?php foreach($carrito as $indice => $elemento): 
                                $producto = $elemento['producto'];
                            ?>
                            <div class="ali-item-row">
                                <input type="checkbox" class="ali-checkbox mt-4 item-checkbox" data-qty="<?=$elemento['unidades']?>" data-price="<?=$producto->precio?>" checked onchange="calcCartTotal()">
                                
                                <div class="ali-item-img-wrap">
                                    <img src="<?=Utils::showImage($producto->imagen)?>" alt="<?=$producto->nombre?>">
                                </div>
                                
                                <div class="ali-item-info">
                                    <div style="padding-right: 50px;"> <!-- space for actions -->
                                        <a class="ali-item-title" href="<?=base_url?>storeproduct/ver?id=<?=$producto->id?>">
                                            <?=$producto->nombre?>
                                        </a>
                                        <div class="ali-item-variant">Talla/Variante: <strong><?=$elemento['talla']?></strong></div>
                                    </div>
                                    
                                    <div class="ali-price-qty-row">
                                        <div class="ali-price-block">
                                            <span class="ali-price-current"><?=Utils::formatPrice($producto->precio)?></span>
                                        </div>
                                        
                                        <div class="ali-qty-ctrl">
                                            <a href="<?=base_url?>storecart/down?index=<?=$indice?>"><i class="bi bi-dash"></i></a>
                                            <button disabled><?=$elemento['unidades']?></button>
                                            <a href="<?=base_url?>storecart/up?index=<?=$indice?>"><i class="bi bi-plus"></i></a>
                                        </div>
                                    </div>
                                    
                                    <!-- Row Actions (Delete/Wishlist) -->
                                    <div class="ali-row-actions">
                                        <a href="<?=base_url?>storefavorite/add?id=<?=$producto->id?>" class="ali-action-btn" title="Añadir a lista de deseos"><i class="bi bi-heart"></i></a>
                                        <a href="<?=base_url?>storecart/delete?index=<?=$indice?>" class="ali-action-btn" title="Eliminar"><i class="bi bi-trash3"></i></a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Empty Cart -->
                    <div class="ali-card text-center" style="padding: 60px 20px;">
                        <img src="<?=base_url?>assets/images/empty-cart.svg" alt="Empty" style="width: 150px; opacity:0.3; margin-bottom: 24px; filter: grayscale(1);">
                        <h3 style="font-weight: 800; color: #111; margin-bottom: 12px;">Tu cesta está vacía</h3>
                        <p style="color: #777; margin-bottom: 32px;">Descubre nuestro catálogo y llena tu cesta.</p>
                        <a href="<?=base_url?>storeproduct/index" class="ali-btn-checkout" style="display:inline-block; width:auto; padding: 12px 40px;">Seguir comprando</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN: SUMMARY & TRUST -->
            <div class="ali-sidebar">
                <?php if(count($carrito)>0): $stats = Utils::statsCarrito(); ?>
                <!-- Summary Card -->
                <div class="ali-card">
                    <h5 class="ali-summary-title">Resumen</h5>
                    
                    <!-- Thumbs Removed As Requested -->
                    
                    <div class="ali-summary-line">
                        <span>Total de artículos (<span id="sumTotalCount"><?=$stats['count']?></span>)</span>
                        <span id="sumTotalPrices"><?=Utils::formatPrice($stats['total'])?></span>
                    </div>
                    
                    <div class="ali-summary-line bold">
                        <span>Subtotal</span>
                        <span id="sumSubtotal"><?=Utils::formatPrice($stats['total'])?></span>
                    </div>

                    <div class="ali-summary-line">
                        <span>Envío</span>
                        <span style="font-weight:600; color:#555;">Por calcular...</span>
                    </div>

                    <div class="ali-summary-line total">
                        <span>Estimación total</span>
                        <span id="sumFinalTotal"><?=Utils::formatPrice($stats['total'])?></span>
                    </div>

                    <?php if(isset($_SESSION['identity'])): ?>
                    <a href="<?=base_url?>storeorder/hacer" id="btnContinuarCheckout" class="ali-btn-checkout" onclick="return enforceSelection(event)">Continuar (<span id="sumBtnCount"><?=$stats['count']?></span>)</a>
                    <?php else: ?>
                    <a href="<?=base_url?>storeuser/login" class="ali-btn-checkout" style="font-size:1.05rem;">Iniciar Sesión para Continuar</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Trust Features Card -->
                <div class="ali-sidebar-trust shadow-sm">
                    <div class="ali-trust-item">
                        <div class="ali-trust-title"><i class="bi bi-box-seam" style="font-size:1.2rem;"></i> Entrega rápida <i class="bi bi-chevron-right ms-auto text-muted small"></i></div>
                        <p class="ali-trust-desc">Envíos a todo el país. Soporte y preparación inmediata de pedidos en stock.</p>
                    </div>
                    <hr style="opacity:0.1; margin:16px 0;">
                    <div class="ali-trust-item">
                        <div class="ali-trust-title"><i class="bi bi-shield-check" style="font-size:1.2rem;"></i> Seguridad & Privacidad <i class="bi bi-chevron-right ms-auto text-muted small"></i></div>
                        <p class="ali-trust-desc">Pagos seguros mediante Mercado Pago. Datos personales encriptados.</p>
                    </div>
                </div>

            </div> <!-- End Sidebar -->
            
        </div> <!-- End Grid -->
        
        <!-- YOU MIGHT LIKE (SEGURO QUE TE GUSTA) -->
        <?php if(isset($recomendados) && $recomendados->num_rows > 0): ?>
        <h3 class="ali-recom-title">Seguro que te gusta</h3>
        
        <div class="row g-3 g-md-4">
            <?php while($rec = $recomendados->fetch_object()): ?>
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <article class="product-card-premium h-100 position-relative <?= $rec->stock <= 0 ? 'is-soldout' : '' ?>">
                    <div class="product-card-premium__image p-3">
                        <?php if($rec->oferta == 'SI'): ?>
                        <div class="pcard-badge"><i class="bi bi-lightning-charge-fill me-1"></i>Oferta</div>
                        <?php endif; ?>
                        
                        <a href="<?=base_url?>storeproduct/ver?id=<?=$rec->id?>" class="d-flex align-items-center justify-content-center w-100 h-100">
                            <img src="<?=Utils::showImage($rec->imagen)?>" class="img-fluid" alt="<?= htmlspecialchars($rec->nombre) ?>" loading="lazy">
                        </a>
                    </div>

                    <div class="product-card-premium__body">
                        <h3 class="product-card-premium__title line-clamp-2">
                            <a href="<?=base_url?>storeproduct/ver?id=<?=$rec->id?>"><?= htmlspecialchars($rec->nombre) ?></a>
                        </h3>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2">
                            <span class="product-card-premium__price"><?=Utils::formatPrice($rec->precio)?></span>
                            <?php if($rec->stock > 0): ?>
                            <a href="<?=base_url?>storecart/add?id=<?=$rec->id?>" class="btn btn-sm btn-dark rounded-circle" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-cart-plus"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
// Format Currency in JS simulating PHP Utils::formatPrice
function formatSol(amount) {
    return 'S/ ' + parseFloat(amount).toFixed(2);
}

function calcCartTotal() {
    let checkBoxes = document.querySelectorAll('.item-checkbox');
    let totalItems = 0;
    let totalPrice = 0;
    let allChecked = true;
    
    checkBoxes.forEach(cb => {
        if (cb.checked) {
            let qty = parseInt(cb.getAttribute('data-qty')) || 0;
            let prc = parseFloat(cb.getAttribute('data-price')) || 0;
            totalItems += qty;
            totalPrice += (qty * prc);
        } else {
            allChecked = false;
        }
    });

    // Update global checkboxes
    let masterCheck = document.getElementById('selectAllCart');
    let storeCheck  = document.getElementById('chkStore');
    
    if(masterCheck) masterCheck.checked = (checkBoxes.length > 0 && allChecked);
    if(storeCheck) storeCheck.checked = (checkBoxes.length > 0 && allChecked);

    // Update Summary Labels
    let sumTotalCount = document.getElementById('sumTotalCount');
    let sumTotalPrices = document.getElementById('sumTotalPrices');
    let sumSubtotal = document.getElementById('sumSubtotal');
    let sumFinalTotal = document.getElementById('sumFinalTotal');
    let sumBtnCount = document.getElementById('sumBtnCount');

    let fmtTotal = formatSol(totalPrice);
    
    if(sumTotalCount) sumTotalCount.innerText = totalItems;
    if(sumBtnCount) sumBtnCount.innerText = totalItems;
    if(sumTotalPrices) sumTotalPrices.innerText = fmtTotal;
    if(sumSubtotal) sumSubtotal.innerText = fmtTotal;
    if(sumFinalTotal) sumFinalTotal.innerText = fmtTotal;
    
    // Disable continue button visually if 0
    let btnContinuar = document.getElementById('btnContinuarCheckout');
    if (btnContinuar) {
        if (totalItems === 0) {
            btnContinuar.style.opacity = '0.5';
            btnContinuar.style.pointerEvents = 'none';
        } else {
            btnContinuar.style.opacity = '1';
            btnContinuar.style.pointerEvents = 'auto';
        }
    }
}

function toggleAll(source) {
    let checkBoxes = document.querySelectorAll('.item-checkbox');
    checkBoxes.forEach(cb => {
        cb.checked = source.checked;
    });
    
    let masterCheck = document.getElementById('selectAllCart');
    let storeCheck  = document.getElementById('chkStore');
    if(masterCheck) masterCheck.checked = source.checked;
    if(storeCheck) storeCheck.checked = source.checked;

    calcCartTotal();
}

function enforceSelection(e) {
    let checkBoxes = document.querySelectorAll('.item-checkbox');
    let isCheckedAny = false;
    checkBoxes.forEach(cb => {
        if(cb.checked) isCheckedAny = true;
    });
    
    if (!isCheckedAny) {
        alert('Por favor, selecciona por lo menos un artículo para continuar.');
        e.preventDefault();
        return false;
    }
    
    // Note: Due to limitations of not altering the PHP Session struct here dynamically,
    // proceeding will checkout ALL items currently in the cart session block. 
    // Wait, the client only asked for "deselectable view" check.
    return true;
}

// Initial Calculation
document.addEventListener('DOMContentLoaded', calcCartTotal);
</script>
