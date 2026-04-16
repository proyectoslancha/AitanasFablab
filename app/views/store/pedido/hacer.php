<?php 
$conf_header = new StoreConfig();
$empresa_data = $conf_header->getAll();

// Phase 3 — Load saved addresses if user is logged in
$address_saved = null;
$addresses_list = null;
if(isset($_SESSION['identity'])) {
    $addrModel = new StoreAddress();
    $address_saved  = $addrModel->getPrincipal($_SESSION['identity']->id);
    $addresses_list = $addrModel->getByUser($_SESSION['identity']->id);
}
?>
<?php if(isset($_SESSION['identity'])): ?>
<style>
/* ══════════════════════════════════════════════════════
   ALIEXPRESS-STYLE CHECKOUT
   ══════════════════════════════════════════════════════ */
nav.corporate-navbar, footer, .whatsapp-btn { display: none !important; }
body { background: #f5f5f5 !important; font-family: 'Outfit', sans-serif; }

/* ── Top Bar ─────────────────────────────────────────── */
.ali-topbar {
    background: #fff;
    border-bottom: 1px solid #e8e8e8;
    padding: 12px 0;
    position: sticky; top: 0; z-index: 100;
}
.ali-topbar-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ali-logo { font-size: 1.3rem; font-weight: 800; color: #333; text-decoration: none; letter-spacing: -0.03em; }
.ali-logo span { color: #ff5722; }
.ali-secure-badge { display: flex; align-items: center; gap: 6px; color: #666; font-size: 0.8rem; font-weight: 500; }

/* ── Step Breadcrumb ─────────────────────────────────── */
.ali-breadcrumb {
    background: #fff;
    border-bottom: 1px solid #e8e8e8;
    padding: 10px 0;
}
.ali-breadcrumb-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 20px;
    display: flex; align-items: center; gap: 6px;
    font-size: 0.82rem; color: #999;
}
.ali-breadcrumb .step-active { color: #333; font-weight: 700; }

/* ── Layout ──────────────────────────────────────────── */
.ali-checkout-wrap {
    max-width: 1200px;
    margin: 24px auto 60px;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 16px;
    align-items: start;
}
@media (max-width: 991px), (orientation: portrait) {
    .ali-checkout-wrap { display: flex; flex-direction: column; }
    .ali-main        { display: flex; flex-direction: column; }
    #section-address { order: 1; }
    #section-items   { order: 2; }
    #section-payment { order: 3; }
    .ali-sidebar     { order: 4; }
}

/* ── Cards / Sections ────────────────────────────────── */
.ali-card {
    background: #fff;
    border-radius: 4px;
    border: 1px solid #e8e8e8;
    margin-bottom: 12px;
    overflow: hidden;
}
.ali-card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ali-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}
.ali-step-num {
    width: 24px; height: 24px;
    background: #333; color: #fff;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 700; flex-shrink: 0;
}
.ali-step-num.inactive { background: #ccc; }
.ali-card-body { padding: 20px; }

/* ── Form Fields ─────────────────────────────────────── */
.ali-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
    display: block;
}
.ali-input {
    width: 100%;
    height: 44px;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    padding: 0 14px;
    font-size: 0.95rem;
    color: #333;
    background: #fafafa;
    transition: border-color 0.15s, box-shadow 0.15s;
    outline: none;
    font-family: 'Outfit', sans-serif;
}
.ali-input:focus { border-color: var(--core-secondary); box-shadow: 0 0 0 2px rgba(37,99,235,0.12); background: #fff; }
.ali-input.is-invalid { border-color: #f44336; }
.field-error-msg { display: none; font-size: 0.75rem; color: #f44336; font-weight: 600; margin-top: 4px; }
.field-error-msg.visible { display: block; }

/* ── Saved Address Pills ─────────────────────────────── */
.saved-addr-pill {
    border: 1px solid #e8e8e8;
    border-radius: 4px;
    padding: 12px 14px;
    cursor: pointer;
    transition: border-color 0.15s, background 0.15s;
    display: flex; align-items: flex-start; gap: 10px;
    background: #fafafa;
}
.saved-addr-pill:hover { border-color: var(--core-secondary); background: rgba(37,99,235,0.03); }
.saved-addr-pill.selected { border-color: var(--core-secondary); background: rgba(37,99,235,0.05); }
.saved-addr-pill .pill-check {
    width: 18px; height: 18px; border: 2px solid #d9d9d9;
    border-radius: 50%; flex-shrink: 0; margin-top: 2px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.15s;
}
.saved-addr-pill.selected .pill-check { border-color: var(--core-secondary); background: var(--core-secondary); }
.saved-addr-pill.selected .pill-check::after { content: '✓'; color: #fff; font-size: 0.6rem; font-weight: 900; }

/* ── CTA Buttons ─────────────────────────────────────── */
.btn-ali-primary {
    background: var(--core-secondary);
    color: #fff !important;
    border: none;
    border-radius: 4px;
    padding: 12px 28px;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Outfit', sans-serif;
}
.btn-ali-primary:hover { background: var(--core-secondary-hover); transform: translateY(-1px); }
.btn-ali-primary:active { transform: translateY(0); }
.btn-ali-secondary {
    background: transparent;
    color: #666;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    padding: 8px 16px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
    font-family: 'Outfit', sans-serif;
}
.btn-ali-secondary:hover { border-color: var(--core-secondary); color: var(--core-secondary); }

/* ── Sidebar / Order Summary ─────────────────────────── */
@media (min-width: 992px) { .ali-sidebar { position: sticky; top: 80px; align-self: start; } }
.ali-order-card { background: #fff; border: 1px solid #e8e8e8; border-radius: 4px; overflow: hidden; }
.ali-order-header { padding: 14px 20px; background: #f9f9f9; border-bottom: 1px solid #e8e8e8; }
.ali-order-header h6 { margin: 0; font-size: 0.9rem; font-weight: 700; color: #333; }

.ali-product-item {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid #f5f5f5;
}
.ali-product-img {
    width: 56px; height: 56px; border: 1px solid #f0f0f0;
    border-radius: 4px; overflow: hidden; flex-shrink: 0;
    background: #fafafa;
}
.ali-product-img img { width: 100%; height: 100%; object-fit: contain; }
.ali-product-name { font-size: 0.82rem; font-weight: 600; color: #333; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.ali-product-meta { font-size: 0.75rem; color: #999; margin-top: 2px; }
.ali-product-price { font-size: 0.9rem; font-weight: 700; color: #ff5722; flex-shrink: 0; margin-left: auto; }

.ali-totals { padding: 16px 20px; }
.ali-total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 0.85rem; color: #666; }
.ali-total-row.discount { color: #27ae60; font-weight: 600; }
.ali-total-row.final { margin-top: 12px; padding-top: 12px; border-top: 1px solid #f0f0f0; margin-bottom: 0; }
.ali-total-row.final .label { font-size: 0.95rem; font-weight: 700; color: #333; }
.ali-total-row.final .value { font-size: 1.4rem; font-weight: 800; color: var(--core-secondary); }

.ali-place-order-btn {
    display: block; width: calc(100% - 40px);
    margin: 0 20px 20px;
    background: var(--core-secondary);
    color: #fff;
    text-align: center;
    border: none;
    border-radius: 4px;
    padding: 14px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    font-family: 'Outfit', sans-serif;
    transition: background 0.15s, transform 0.1s;
    letter-spacing: 0.01em;
}
.ali-place-order-btn:hover { background: var(--core-secondary-hover); transform: translateY(-1px); }

/* ── Trust Row ───────────────────────────────────────── */
.ali-trust-row {
    display: flex; flex-wrap: wrap; gap: 12px;
    padding: 14px 20px;
    border-top: 1px solid #f5f5f5;
}
.ali-trust-item { display: flex; align-items: center; gap: 5px; font-size: 0.72rem; color: #888; font-weight: 500; }

/* ── Disabled step overlay ────────────────────────────── */
.ali-card.locked { opacity: 0.45; pointer-events: none; }
.ali-card.locked .ali-card-header { background: #f9f9f9; }

/* ── PCI Badge ───────────────────────────────────────── */
.pci-badge {
    background: #f0faf4;
    border: 1px solid #c3e6cb;
    border-radius: 4px;
    padding: 10px 14px;
    display: flex; align-items: flex-start; gap: 10px;
    margin-bottom: 16px;
}

/* ── MercadoPago Brick Overrides ────────────────────── */
#paymentBrick_container { min-height: unset; }

/* Recortar padding inferior del bloque azul de la tarjeta seleccionada */
[class*="mp-checkout-bricks__payment-option"] {
    padding-bottom: 6px !important;
}

/* Logos VISA/MC/etc: reducir margen superior e inferior */
[class*="mp-checkout-bricks__container"] {
    margin-top: 4px !important;
    margin-bottom: 4px !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

/* Interlineado compacto en textos interiores */
[class*="mp-checkout-bricks"] label,
[class*="mp-checkout-bricks"] span,
[class*="mp-checkout-bricks"] p {
    line-height: 1.25 !important;
}
</style>

<!-- ══ TOP BAR ══════════════════════════════════════════════ -->
<div class="ali-topbar">
    <div class="ali-topbar-inner">
        <a href="<?=base_url?>" target="_blank" class="ali-logo" style="display:flex; align-items:center; gap:8px;">
            <?php 
            $header_logo = $empresa_data->logo ?? '';
            if(!empty($header_logo)):
                $header_logo_src = (strpos($header_logo, 'http') === 0) ? $header_logo : base_url . 'assets/img/logo/' . $header_logo;
            ?>
                <img src="<?= htmlspecialchars($header_logo_src) ?>" alt="Logo" height="32" style="object-fit: contain; max-width: 140px;">
            <?php endif; ?>
            <span style="font-weight:800; color:#333; letter-spacing:-0.03em;"><?=htmlspecialchars($empresa_data->nombre_empresa ?? 'AitanasFabLab')?></span>
        </a>
        <div class="ali-secure-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Compra 100% Segura
        </div>
        <a href="<?=base_url?>storecart/index" style="font-size:0.8rem; color:#999; text-decoration:none;">
            ← Volver al carrito
        </a>
    </div>
</div>

<!-- ══ BREADCRUMB ══════════════════════════════════════════════ -->
<div class="ali-breadcrumb">
    <div class="ali-breadcrumb-inner">
        <span>Carrito</span>
        <span>›</span>
        <span class="step-active">Confirmación del pedido</span>
    </div>
</div>

<!-- ══ MAIN LAYOUT ══════════════════════════════════════════════ -->
<div class="ali-checkout-wrap">

    <!-- ═══ LEFT COLUMN ════════════════════════════════════ -->
    <div class="ali-main">

        <!-- ─── 1: DIRECCIÓN DE ENTREGA ─────────────── -->
        <div id="section-address" class="ali-card" style="margin-bottom:12px; border-radius:12px;">
            <div class="ali-card-header" style="padding:20px 24px 16px; display:flex; justify-content:space-between; align-items:flex-start;">
                <h5 class="ali-card-title" style="margin:0; font-size:1.15rem; font-weight:800; color:#111;">Dirección de entrega</h5>
                <?php if($address_saved || ($addresses_list && $addresses_list->num_rows > 0)): ?>
                <button type="button" id="btnEditShipping" onclick="openAddressManagerModal()" style="background:none; border:none; color:var(--core-secondary); font-size:0.95rem; font-weight:600; text-decoration:none; cursor:pointer; padding:0;">Modificar</button>
                <?php endif; ?>
            </div>
            
            <div class="ali-card-body" style="padding:0 24px 24px;">
                <?php if($address_saved): ?>
                <!-- Read-only Summary -->
                <div id="shippingSummary" style="font-size:0.95rem; color:#111; line-height:1.5;">
                    <div style="font-weight:800; font-size:1rem; margin-bottom:4px;" id="sum-name">
                        <?=htmlspecialchars($address_saved->nombre_destinatario)?> 
                        <span style="font-weight:400; color:#555; margin-left:8px;">Celular: <?=htmlspecialchars($address_saved->telefono)?></span>
                    </div>
                    <div id="sum-address" style="color:#555;">
                        <?=htmlspecialchars($address_saved->direccion)?><br>
                        <?=htmlspecialchars($address_saved->ciudad)?>, <?=htmlspecialchars($address_saved->provincia)?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Editable Form / Address Selection (Hidden by default if saved exists) -->
                <div id="shippingContent" style="display: <?= $address_saved ? 'none' : 'block' ?>; padding-top: <?= $address_saved ? '16px' : '0' ?>;">
                    <?php if($addresses_list && $addresses_list->num_rows > 0): ?>
                    <div class="mb-4" id="savedAddressesSection">
                        <div class="d-flex flex-column gap-2" id="savedAddressList">
                        <?php 
                        $addresses_list->data_seek(0);
                        while($addr = $addresses_list->fetch_object()): 
                            $is_sel = ($address_saved && $addr->id == $address_saved->id) || (!$address_saved && $addr->es_principal);
                        ?>
                            <div class="saved-addr-pill <?=$is_sel ? 'selected' : ''?>"
                                 onclick="selectSavedAddress(this)"
                                 data-id="<?=$addr->id?>"
                                 data-nombre="<?=htmlspecialchars($addr->nombre_destinatario)?>"
                                 data-tel="<?=htmlspecialchars($addr->telefono)?>"
                                 data-dir="<?=htmlspecialchars($addr->direccion)?>"
                                 data-ciu="<?=htmlspecialchars($addr->ciudad)?>"
                                 data-pro="<?=htmlspecialchars($addr->provincia)?>"
                                 data-saved-dni="<?=htmlspecialchars($addr->dni ?? '')?>"
                                 style="cursor:pointer; display:flex; align-items:center; gap:16px; padding:16px; border:2px solid transparent; border-radius:8px; transition:0.2s; position:relative;">
                                
                                <div class="pill-check" style="width:20px; height:20px; border-radius:50%; border:2px solid #ccc; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <div class="inner-dot" style="width:10px; height:10px; border-radius:50%; background:var(--core-secondary); display:none;"></div>
                                </div>
                                <div style="flex:1; min-width:0;">
                                    <div style="font-size:0.9rem; font-weight:700; color:#333;">
                                        <?=htmlspecialchars($addr->nombre_destinatario)?>
                                    </div>
                                    <div style="font-size:0.8rem; color:#666; margin-top:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        <?=htmlspecialchars($addr->direccion)?>, <?=htmlspecialchars($addr->ciudad)?>, <?=htmlspecialchars($addr->provincia)?>
                                    </div>
                                    <div style="font-size:0.8rem; color:#666;">Celular: <?=htmlspecialchars($addr->telefono)?></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        </div>
                        
                        <div id="btnAddNewAddressContainer" style="margin-top:16px;">
                            <button type="button" onclick="showNewAddressForm()" style="background:none; border:none; color:var(--core-secondary); font-size:0.95rem; font-weight:700; cursor:pointer; padding:0; display:flex; align-items:center; gap:6px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                Añadir una dirección nueva
                            </button>
                        </div>
                        
                        <!-- Confirm Address Button (When modifying) -->
                        <?php if($address_saved): ?>
                        <div style="margin-top:24px; display:flex; justify-content:flex-end;">
                            <button type="button" class="btn-ali-primary" onclick="confirmAddressSelection()" style="border-radius:24px; padding:10px 32px; font-size:1rem;">Confirmar dirección</button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                        <!-- Empty State for No Addresses -->
                        <div id="noAddressEmptyState" style="text-align:center; padding:40px 20px; background:#fafafa; border-radius:12px; border:1px dashed #ddd;">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5" style="margin-bottom:16px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <h6 style="font-weight:700; color:#555; margin-bottom:8px;">Aún no tienes direcciones guardadas</h6>
                            <button type="button" onclick="showNewAddressForm()" class="btn-ali-secondary" style="border-radius:20px; padding:10px 24px; font-weight:600; margin-top:12px;">
                                + Agregar mi primera dirección
                            </button>
                        </div>
                    <?php endif; ?>
                </div><!-- /shippingContent -->
            </div>
        </div>

        <!-- ─── 2: MÉTODOS DE PAGO ─────────────── -->
        <div id="section-payment" class="ali-card" style="margin-bottom:12px; border-radius:12px;">
            <div class="ali-card-header" style="padding:20px 24px 16px;">
                <h5 class="ali-card-title" style="margin:0; font-size:1.15rem; font-weight:800; color:#111;">Métodos de pago</h5>
            </div>
            <div class="ali-card-body" style="padding:0 24px 24px;">

                <?php if(!empty($_SESSION['identity']->mp_customer_id)): ?>
                <!-- Saved Cards Slot (AliExpress-style, loaded async) -->
                <div id="savedCardsCheckoutList" style="display:flex;flex-direction:column;gap:0;"></div>
                <?php endif; ?>

                <!-- Add New Card Row -->
                <div id="addNewCardRow" onclick="selectAddNewCard()" style="display:flex; align-items:center; gap:16px; cursor:pointer; padding:10px 0;">
                    <input type="radio" name="payment_method" id="radioCard" style="accent-color:var(--core-secondary); width:20px; height:20px; cursor:pointer; pointer-events:none;">
                    <label for="radioCard" style="display:flex; flex-direction:column; cursor:pointer; margin:0;">
                        <div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#333; font-size:0.92rem;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="1.5"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                            Añadir una tarjeta nueva
                        </div>
                        <div style="display:flex; gap:4px; margin-top:6px; margin-left:30px;">
                            <div style="width:32px; height:20px; background:#f0f0f0; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:0.55rem; font-weight:800; color:#1434cb;">VISA</div>
                            <div style="width:32px; height:20px; background:#f0f0f0; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:0.55rem; font-weight:800; color:#ff5f00;">MC</div>
                            <div style="width:32px; height:20px; background:#f0f0f0; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:0.5rem; font-weight:800; color:#002663;">AMEX</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- ─── 3: ARTÍCULOS DEL PEDIDO ─────────────── -->
        <div id="section-items" class="ali-card" style="margin-bottom:12px; border-radius:12px;">
            <div class="ali-card-header" style="padding:20px 24px 16px; display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="background:#ffda00; color:#000; font-weight:800; font-size:0.7rem; padding:2px 6px; border-radius:4px;">A</span>
                    <h5 class="ali-card-title" style="margin:0; font-size:1.05rem; font-weight:800; color:#111;">Enviado por Aitanas</h5>
                </div>
                <button type="button" data-bs-toggle="modal" data-bs-target="#itemsModal" style="background:none; border:none; color:var(--core-secondary); font-size:0.95rem; font-weight:800; cursor:pointer; padding:0; display:flex; align-items:center; gap:2px;">
                    Ver(<?=count($_SESSION['carrito'] ?? [])?>)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
            
            <div class="ali-card-body" style="padding:0 24px 24px;">
                <div style="display:flex; gap:16px; overflow-x:auto; padding-bottom:12px;">
                    <?php 
                    $stats = Utils::statsCarrito();
                    foreach(($_SESSION['carrito'] ?? []) as $indice => $elemento): 
                        $producto = $elemento['producto']; 
                    ?>
                    <div style="width:110px; flex-shrink:0;">
                        <div style="background:#f4f4f4; border-radius:8px; overflow:hidden; aspect-ratio:1; display:flex; align-items:center; justify-content:center; margin-bottom:8px;">
                            <img src="<?=Utils::showImage($producto->imagen)?>" alt="<?=htmlspecialchars($producto->nombre)?>" style="max-width:100%; max-height:100%; object-fit:contain;">
                        </div>
                        <div style="font-size:1rem; font-weight:800; color:#111;"><?=Utils::formatPrice($producto->precio)?></div>
                        <div style="font-size:0.85rem; color:#777; margin-top:2px;">Cant: <?=$elemento['unidades']?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:8px; border-top:1px solid #f0f0f0; padding-top:16px;">
                    <div style="font-size:0.95rem; color:#111; font-weight:700;">Envío: Gratis</div>
                    <div style="font-size:0.85rem; color:#777; margin-top:4px;">Entrega estimada: 3 - 5 días hábiles</div>
                </div>
            </div>
        </div>

    </div><!-- /ali-main -->

    <!-- ═══ RIGHT SIDEBAR (RESUMEN) ══════════════════════════════════ -->
    <div class="ali-sidebar">
        
        <!-- Summary Card -->
        <div class="ali-card" style="border-radius:12px; margin-bottom:16px;">
            <div class="ali-card-header" style="padding:20px 24px 16px;">
                <h5 class="ali-card-title" style="margin:0; font-size:1.15rem; font-weight:800; color:#111;">Resumen</h5>
            </div>
            
            <div class="ali-card-body" style="padding:0 24px 24px;">
                <div class="ali-totals" style="margin-top:0;">
                    <div class="ali-total-row" style="margin-bottom:12px; font-size:0.95rem;">
                        <span style="color:#555;">Subtotal</span>
                        <span style="font-weight:700; color:#111;"><?=Utils::formatPrice($stats['total'])?></span>
                    </div>

                    <!-- Coupon Row (AliExpress-style expandable) -->
                    <?php if(Utils::isModuleActive('module_eco_cupones')): ?>
                    <div style="margin-bottom:12px;">
                        <?php if(!isset($_SESSION['cupon'])): ?>
                        <div id="couponToggleRow" style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; padding:10px 0; border-top:1px solid #f5f5f5; border-bottom:1px solid #f5f5f5;" onclick="toggleCouponInput()">
                            <span style="font-size:0.88rem; color:#555; display:flex; align-items:center; gap:6px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6"/><rect x="2" y="7" width="20" height="5" rx="1"/><line x1="12" y1="12" x2="12" y2="17"/></svg>
                                Código de cupón
                            </span>
                            <span id="couponArrow" style="font-size:1rem; color:#999; transition:transform 0.2s; line-height:1;">+</span>
                        </div>
                        <div id="couponInputRow" style="display:none; padding:12px 0; border-bottom:1px solid #f5f5f5;">
                            <form action="<?=base_url?>storecart/aplicarCupon" method="POST" style="display:flex; gap:8px;">
    <?= Utils::csrfField(); ?>
                                <input type="text" name="codigo" placeholder="Ej: DESCUENTO10" class="ali-input" style="flex:1; height:38px; text-transform:uppercase; font-size:0.9rem;" required>
                                <button type="submit" style="background:var(--core-secondary); color:#fff; border:none; border-radius:4px; padding:0 18px; font-weight:700; cursor:pointer; font-size:0.88rem; white-space:nowrap;">Aplicar</button>
                            </form>
                        </div>
                        <?php else: ?>
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-top:1px solid #f5f5f5; border-bottom:1px solid #f5f5f5;">
                            <span style="font-size:0.88rem; color:#27ae60; display:flex; align-items:center; gap:6px; font-weight:700;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <?=$_SESSION['cupon']['codigo']?> (-<?=$_SESSION['cupon']['porcentaje']?>%)
                            </span>
                            <a href="<?=base_url?>storecart/borrarCupon" style="color:#e74c3c; font-size:0.8rem; font-weight:700; text-decoration:none;">× Quitar</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="ali-total-row" style="margin-bottom:16px; font-size:0.95rem;">
                        <span style="color:#555;">Gastos de envío</span>
                        <span style="font-weight:700; color:#111;"><?= $stats['total'] >= 200 ? 'Gratis' : Utils::formatPrice(10) ?></span>
                    </div>
                    
                    <?php if($stats['descuento'] > 0): ?>
                    <div class="ali-total-row" style="margin-bottom:16px; font-size:0.95rem; color:#e74c3c;">
                        <span>Descuento</span>
                        <span style="font-weight:700;">- <?=Utils::formatPrice($stats['descuento'])?></span>
                    </div>
                    <?php endif; ?>

                    <div class="ali-total-row final" style="margin-top:16px; padding-top:16px; border-top:1px solid #eee; margin-bottom:24px;">
                        <span class="label" style="font-size:1.1rem; color:#111; font-weight:800;">Total</span>
                        <span class="value" style="font-size:1.4rem; color:#111; font-weight:800;"><?=Utils::formatPrice($stats['total_con_descuento'] ?? $stats['total'])?></span>
                    </div>
                </div>

                <button type="button" class="btn-ali-primary" onclick="continueToPayment()" id="btn-continue" style="width:100%; border-radius:32px; padding:14px; font-size:1.1rem; font-weight:800; background:var(--core-secondary); color:#fff; border:none; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    Realizar pedido
                </button>
                
                <div style="font-size:0.7rem; color:#888; text-align:center; margin-top:16px; line-height:1.4;">
                    Al hacer click en 'Realizar pedido' confirmo haber leído y aceptado los <a href="#" style="color:var(--core-secondary); text-decoration:none;">términos y condiciones</a>.
                </div>
            </div>
        </div>

        <!-- Trust Box 1 -->
        <div class="ali-card" style="border-radius:12px; margin-bottom:16px; padding:16px 20px;">
            <div style="font-weight:800; color:#111; font-size:0.95rem; display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--core-secondary)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Aitanas
            </div>
            <div style="font-size:0.8rem; color:#666; line-height:1.4;">
                Aitanas mantiene seguros tu información y tu pago.
            </div>
        </div>

        <!-- Trust Box 2 -->
        <div class="ali-card" style="border-radius:12px; padding:16px 20px;">
            <div style="font-weight:800; color:#111; font-size:0.95rem; display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--core-secondary)" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Entrega rápida
            </div>
            <div style="font-size:0.8rem; color:#aaa; line-height:1.5;">
                <span style="color:#27ae60;">✓</span> Reembolso por pérdida del paquete<br>
                <span style="color:#27ae60;">✓</span> Artículos dañados<br>
                <span style="color:#27ae60;">✓</span> Reembolso si no llega en 30 días
            </div>
        </div>

    </div>
</div><!-- /ali-checkout-wrap -->

<!-- ══ PAYMENT MODAL ══════════════════════════════════════════ -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content border-0" style="border-radius:12px; overflow:hidden; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
            <div style="padding:16px 20px; background:#fff; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="width:28px;height:28px;background:var(--core-secondary);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    </div>
                    <div>
                        <div style="font-size:1.05rem;font-weight:800;color:#333;line-height:1.2;">Añadir tarjeta de pago</div>
                        <div style="font-size:0.75rem;color:#999;line-height:1.2;">Paso final</div>
                    </div>
                </div>
                <button type="button" data-bs-dismiss="modal" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:#aaa;padding:0;line-height:1;" aria-label="Cerrar">✕</button>
            </div>

            <!-- Address Summary Banner -->
            <div style="padding:12px 20px;background:#fcfcfc;border-bottom:1px solid #f0f0f0;font-size:0.8rem;color:#555;display:flex;align-items:center;gap:6px;line-height:1.3;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--core-secondary)" stroke-width="2" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span id="payModalAddrText" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:260px;">—</span>
                <button type="button" data-bs-dismiss="modal" onclick="editShipping()" style="margin-left:auto;background:none;border:none;color:var(--core-secondary);font-size:0.8rem;font-weight:700;cursor:pointer;padding:0;line-height:1;">Editar</button>
            </div>

            <!-- PCI Badge -->
            <div style="margin:4px 16px 0;padding:4px 8px;background:#f0faf4;border:1px solid #c3e6cb;border-radius:4px;display:flex;align-items:flex-start;gap:6px;position:relative;z-index:2;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2" style="flex-shrink:0;margin-top:0px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <div style="font-size:0.65rem;color:#555;line-height:1.1;">Procesado por <strong>MercadoPago</strong>. Nunca guardamos tu tarjeta.</div>
            </div>

            <!-- MP Brick container -->
            <div style="padding:0px 16px 0px; margin-top:-26px; margin-bottom:-22px; position:relative; z-index:1;">
                <div id="paymentBrick_container"></div>
            </div>


        </div>
    </div>
</div>

<!-- ══ ITEMS MODAL (Ver todos los artículos) ═══════════════ -->
<div class="modal fade" id="itemsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:480px;">
        <div class="modal-content border-0" style="border-radius:12px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.15); max-height:85vh;">
            <div style="padding:16px 20px;background:#fff;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between; position:sticky; top:0; z-index:10;">
                <div style="font-size:1.05rem;font-weight:800;color:#333;">Artículos del pedido</div>
                <button type="button" data-bs-dismiss="modal" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:#aaa;padding:0;" aria-label="Cerrar">✕</button>
            </div>
            
            <div class="modal-body" style="padding:0; background:#f5f5f5;">
                <div style="padding:16px 20px; background:#fff; margin-bottom:8px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:16px;">
                        <span style="background:#ffda00; color:#000; font-weight:800; font-size:0.75rem; padding:3px 8px; border-radius:4px;">A</span>
                        <span style="font-size:1rem; font-weight:800; color:#111;">Enviado por Aitanas</span>
                    </div>
                    
                    <!-- Loop through items -->
                    <div style="display:flex; flex-direction:column; gap:20px;">
                        <?php foreach(($_SESSION['carrito'] ?? []) as $indice => $elemento): 
                            $producto = $elemento['producto']; 
                        ?>
                        <div style="display:flex; gap:14px;">
                            <div style="width:80px; height:80px; background:#f4f4f4; border-radius:6px; overflow:hidden; flex-shrink:0; display:flex; align-items:center; justify-content:center; border:1px solid #f0f0f0;">
                                <img src="<?=Utils::showImage($producto->imagen)?>" alt="<?=htmlspecialchars($producto->nombre)?>" style="max-width:100%; max-height:100%; object-fit:contain;">
                            </div>
                            <div style="flex:1; display:flex; flex-direction:column; justify-content:space-between;">
                                <div>
                                    <div style="font-size:0.9rem; font-weight:600; color:#222; margin-bottom:4px; line-height:1.2; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                        <?=htmlspecialchars($producto->nombre)?>
                                    </div>
                                    <div style="font-size:0.75rem; color:#888;">Cant: <?=$elemento['unidades']?></div>
                                </div>
                                <div style="display:flex; justify-content:flex-end; align-items:center;">
                                    <div style="font-size:1.05rem; font-weight:800; color:#111;">
                                        <?=Utils::formatPrice($producto->precio)?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="padding:16px 20px; background:#fff;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:0.9rem;">
                        <span style="color:#666; font-weight:600;">Costos de envío</span>
                        <span style="color:#111; font-weight:700;">Gratis</span>
                    </div>
                    <div style="font-size:0.8rem; color:#888;">
                        Entrega estimada: <strong style="color:#555;">3 - 5 días hábiles</strong>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- ══ MINI CVV MODAL (saved card one-click payment) ═══════════════ -->
<div class="modal fade" id="cvvModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width:320px;">
        <div class="modal-content border-0" style="border-radius:12px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
            <div style="padding:16px 20px;background:#fff;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between;">
                <div style="font-size:1rem;font-weight:800;color:#333;">Confirmar pago</div>
                <button type="button" data-bs-dismiss="modal" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:#aaa;padding:0;" aria-label="Cerrar">✕</button>
            </div>
            <div style="padding:16px 20px 0;">
                <div style="display:flex;align-items:center;gap:10px;background:#f8f9ff;border:1.5px solid #e0e4ff;border-radius:10px;padding:10px 14px;margin-bottom:14px;">
                    <div id="cvvModalCardIcon" style="width:38px;"></div>
                    <div style="flex:1;">
                        <div id="cvvModalCardLast4" style="font-weight:700;font-size:0.95rem;color:#333;"></div>
                        <div id="cvvModalCardExp" style="font-size:0.72rem;color:#999;"></div>
                    </div>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <label style="font-size:0.8rem;font-weight:700;color:#555;margin-bottom:4px;display:block;">Código de seguridad (CVV)</label>
                <div id="cvvInputContainer" style="width:100%;height:46px;border:1.5px solid #ddd;border-radius:8px;padding:12px 14px;background:#fff;transition:border-color 0.2s;"></div>
                <div id="cvvError" style="color:#e74c3c;font-size:0.75rem;margin-top:5px;display:none;">CVV incorrecto. Inténtalo de nuevo.</div>

                <!-- Installments (only for credit cards) -->
                <div id="cvvInstallmentsRow" style="margin-top:12px;display:none;">
                    <label style="font-size:0.8rem;font-weight:700;color:#555;margin-bottom:4px;display:block;">Cuotas</label>
                    <select id="cvvInstallments" style="width:100%;border:1.5px solid #ddd;border-radius:8px;padding:9px 12px;font-size:0.9rem;color:#333;background:#fff;outline:none;cursor:pointer;">
                        <option value="1">1 cuota (sin interés)</option>
                        <option value="2">2 cuotas</option>
                        <option value="3">3 cuotas</option>
                        <option value="6">6 cuotas</option>
                        <option value="9">9 cuotas</option>
                        <option value="12">12 cuotas</option>
                    </select>
                </div>
            </div>
            <div style="padding:14px 20px 18px;display:flex;flex-direction:column;gap:8px;">
                <button type="button" id="cvvConfirmBtn" onclick="processWithSavedCard()" class="btn-ali-primary" style="font-size:1rem;padding:12px;border-radius:8px;">
                    Confirmar pago
                </button>
                <button type="button" data-bs-dismiss="modal" style="background:none;border:none;color:#aaa;font-size:0.82rem;cursor:pointer;padding:4px;">Cancelar</button>
            </div>
        </div>
    </div>
</div>
<script>
let cvvField = null;

function showCvvModal(cardId) {
    const card = savedCardsData.find(c => c.id == cardId);
    if (!card) return;
    const brand = card.payment_method?.id || 'default';
    const svg   = CARD_BRAND_SVG[brand] ?? CARD_BRAND_SVG.default;
    const last4 = card.last_four_digits || '????';
    const exp   = card.expiration_month + '/' + String(card.expiration_year).slice(-2);
    document.getElementById('cvvModalCardIcon').innerHTML   = svg;
    document.getElementById('cvvModalCardLast4').textContent = '···· ' + last4;
    document.getElementById('cvvModalCardExp').textContent   = 'Vence ' + exp;
    
    document.getElementById('cvvError').style.display = 'none';

    // Initialize MP SecureField for CVV
    if (!cvvField) {
        cvvField = mp.fields.create('securityCode', { placeholder: 'CVV' });
        cvvField.mount('cvvInputContainer');
        cvvField.on('focus', () => document.getElementById('cvvInputContainer').style.borderColor = 'var(--core-secondary)');
        cvvField.on('blur', () => document.getElementById('cvvInputContainer').style.borderColor = '#ddd');
    }

    // Show installments only for credit cards
    const isCredit = card.payment_method?.payment_type_id === 'credit_card';
    const installRow = document.getElementById('cvvInstallmentsRow');
    if (installRow) installRow.style.display = isCredit ? 'block' : 'none';
    if (isCredit) { const sel = document.getElementById('cvvInstallments'); if(sel) sel.value = '1'; }
    const btn = document.getElementById('cvvConfirmBtn');
    btn.disabled = false; btn.innerHTML = 'Confirmar pago';
    new bootstrap.Modal(document.getElementById('cvvModal')).show();
}

async function processWithSavedCard() {
    document.getElementById('cvvError').style.display = 'none';
    const btn = document.getElementById('cvvConfirmBtn');
    btn.disabled = true;
    const origBtnHTML = btn.innerHTML;
    btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 0.8s linear infinite;display:inline-block;"><path d="M21 12a9 9 0 1 1-9-9"/></svg> Procesando...';
    
    let tokenStr;
    try {
        const tokenRes = await mp.createCardToken({
            cardId: selectedSavedCardId
        });
        tokenStr = tokenRes.id;
    } catch (e) {
        console.error('CVV Tokenization error', e);
        document.getElementById('cvvError').innerText = 'CVV inválido o incompleto.';
        document.getElementById('cvvError').style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = origBtnHTML;
        return;
    }

    const addr = window.tempOverrideAddress || {};
    const installments = parseInt(document.getElementById('cvvInstallments')?.value || '1', 10);
    const payload = {
        saved_card_id: selectedSavedCardId,
        token: tokenStr,
        installments,
        additional_data: {
            dni_comprador: addr.dni || '',
            nombre_dest:   addr.nombre || '',
            telefono:      addr.tel || '',
            provincia:     addr.prov || '',
            localidad:     addr.ciudad || '',
            direccion:     addr.dir || ''
        }
    };
    try {
        const json = await fetch('<?=base_url?>storepayment/processWithSavedCard', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).then(r => r.json());
        if (json.status === 'approved') {
            bootstrap.Modal.getInstance(document.getElementById('cvvModal'))?.hide();
            window.location.href = json.redirect;
        } else {
            document.getElementById('cvvError').textContent = json.message || 'Pago rechazado.';
            document.getElementById('cvvError').style.display = 'block';
            btn.disabled = false; btn.innerHTML = 'Confirmar pago';
        }
    } catch(e) {
        document.getElementById('cvvError').textContent = 'Error de red. Inténtalo de nuevo.';
        document.getElementById('cvvError').style.display = 'block';
        btn.disabled = false; btn.innerHTML = 'Confirmar pago';
    }
}
</script>

<!-- ══ ADDRESS MANAGER MODAL ══════════════════════════════════════ -->
<div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width:720px;">
        <div class="modal-content border-0" style="border-radius:14px; box-shadow:0 14px 50px rgba(0,0,0,0.14); overflow:hidden;">

            <!-- Modal Header -->
            <div style="padding:20px 24px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; background:#fff;">
                <h5 id="addrModalTitle" style="margin:0; font-weight:800; font-size:1.1rem; color:#333;">Mis direcciones de entrega</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- Panel A: Address List -->
            <div id="addrPanelList" class="modal-body" style="padding:20px 24px; max-height:70vh; overflow-y:auto;">

                <?php if($addresses_list && $addresses_list->num_rows > 0):
                    $addresses_list->data_seek(0);
                    while($addr = $addresses_list->fetch_object()): ?>
                <div class="mgr-addr-card" id="mgrCard<?=$addr->id?>" 
                     data-principal="<?= ($address_saved && $addr->id == $address_saved->id) ? '1' : '0' ?>"
                     onclick="selectAddressFromManager(this,
                         '<?=htmlspecialchars($addr->id)?>',
                         '<?=htmlspecialchars($addr->nombre_destinatario)?>',
                         '<?=htmlspecialchars($addr->telefono)?>',
                         '<?=htmlspecialchars($addr->direccion)?>',
                         '<?=htmlspecialchars($addr->ciudad)?>',
                         '<?=htmlspecialchars($addr->provincia)?>',
                         '<?=htmlspecialchars($addr->dni ?? '')?>')"
                     style="border:2px solid #eee; border-radius:10px; padding:14px 16px; margin-bottom:12px; background:#fafafa; display:flex; align-items:flex-start; gap:14px; transition:border-color 0.15s, background 0.15s; cursor:pointer;">
                    <!-- Radio circle -->
                    <div class="mgr-radio" style="width:20px; height:20px; border-radius:50%; border:2px solid #ccc; flex-shrink:0; margin-top:3px; display:flex; align-items:center; justify-content:center; transition:all 0.15s;">
                        <div class="mgr-radio-dot" style="width:10px; height:10px; border-radius:50%; background:var(--core-secondary); display:none;"></div>
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div style="font-weight:700; color:#111; font-size:0.95rem; margin-bottom:4px;"><?=htmlspecialchars($addr->nombre_destinatario)?></div>
                        <div style="font-size:0.82rem; color:#666; line-height:1.4;">
                            <?=htmlspecialchars($addr->direccion)?><br>
                            <?=htmlspecialchars($addr->ciudad)?>, <?=htmlspecialchars($addr->provincia)?><br>
                            Tel: <?=htmlspecialchars($addr->telefono)?>
                        </div>
                    </div>
                    <!-- Edit/Delete actions: stop propagation so clicking edit/delete doesn't select -->
                    <div style="display:flex; gap:6px; flex-shrink:0;" onclick="event.stopPropagation();">
                        <button type="button" onclick="editAddressInManager(
                            '<?=htmlspecialchars($addr->id)?>',
                            '<?=htmlspecialchars(addslashes($addr->nombre_destinatario))?>',
                            '<?=htmlspecialchars(addslashes($addr->telefono))?>',
                            '<?=htmlspecialchars(addslashes($addr->direccion))?>',
                            '<?=htmlspecialchars(addslashes($addr->ciudad))?>',
                            '<?=htmlspecialchars(addslashes($addr->provincia))?>',
                            '<?=htmlspecialchars($addr->dni ?? '')?>')"
                            title="Editar" style="background:none; border:1px solid #ddd; border-radius:6px; padding:5px 9px; font-size:1rem; cursor:pointer;">&#9998;</button>
                        <a href="<?=base_url?>storeaddress/delete?id=<?=$addr->id?>&redirect=storeorder/hacer"
                           onclick="return confirm('\u00bfEliminar esta direcci\u00f3n?');"
                           title="Eliminar"
                           style="background:none; border:1px solid #fcc; border-radius:6px; padding:5px 9px; font-size:1rem; cursor:pointer; text-decoration:none; display:flex; align-items:center;">&#128465;</a>
                    </div>
                </div>
                <?php endwhile; endif; ?>

                <!-- Add New button -->
                <button type="button" onclick="showAddAddressForm()" style="width:100%; background:none; border:2px dashed #ddd; border-radius:10px; padding:14px; color:var(--core-secondary); font-weight:700; cursor:pointer; font-size:0.9rem; display:flex; align-items:center; justify-content:center; gap:8px; margin-top:4px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Agregar nueva direcci&oacute;n
                </button>
            </div>

            <!-- Panel B: Add/Edit form (hidden by default) -->
            <div id="addrPanelForm" class="modal-body" style="padding:24px; display:none; max-height:70vh; overflow-y:auto;">
                <input type="hidden" id="edit_addr_id" value="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="ali-label">DNI Titular *</label>
                        <input type="text" id="dni_comprador" class="ali-input" placeholder="Ej: 72740924" maxlength="9" required>
                        <div class="field-error-msg" id="err-dni">&oplus; DNI inv&aacute;lido</div>
                    </div>
                    <div class="col-md-8">
                        <label class="ali-label">Nombre y Apellidos (Quien recibe) *</label>
                        <input type="text" id="nombre_destinatario" class="ali-input" placeholder="Ej: Ana L&oacute;pez">
                        <div class="field-error-msg" id="err-nombre_destinatario">&oplus; Obligatorio</div>
                    </div>
                    <div class="col-md-6">
                        <label class="ali-label">Tel&eacute;fono de Contacto *</label>
                        <input type="tel" id="telefono" class="ali-input" placeholder="+51 987 654 321">
                        <div class="field-error-msg" id="err-telefono">&oplus; Obligatorio</div>
                    </div>
                    <div class="col-12">
                        <label class="ali-label">Direcci&oacute;n *</label>
                        <input type="text" id="direccion" class="ali-input" placeholder="Av. Ejemplo 123, Dpto 4B">
                        <div class="field-error-msg" id="err-direccion">&oplus; Obligatorio</div>
                    </div>
                    <div class="col-md-6">
                        <label class="ali-label">Ciudad / Distrito *</label>
                        <input type="text" id="localidad" class="ali-input" placeholder="Miraflores">
                        <div class="field-error-msg" id="err-localidad">&oplus; Obligatorio</div>
                    </div>
                    <div class="col-md-6">
                        <label class="ali-label">Provincia / Estado *</label>
                        <input type="text" id="provincia" class="ali-input" placeholder="Lima">
                        <div class="field-error-msg" id="err-provincia">&oplus; Obligatorio</div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="padding:14px 24px; border-top:1px solid #eee; display:flex; justify-content:space-between; align-items:center; background:#fcfcfc;">
                <button type="button" id="addrBtnBack" onclick="showAddrList()" style="display:none; background:none; border:none; color:#666; font-size:0.9rem; cursor:pointer; font-weight:600;">&larr; Volver</button>
                <div style="margin-left:auto; display:flex; gap:10px;">
                    <button type="button" class="btn-ali-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" id="addrBtnSave" class="btn-ali-primary" onclick="saveNewAddressAndSelect()" style="display:none;">Guardar y usar</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Mobile sticky bottom bar -->
<div id="stickyPayCta" style="display:none; position:fixed; bottom:0; left:0; right:0; background:#fff; border-top:1px solid #eee; padding:10px 16px; z-index:1050; align-items:center; gap:12px; box-shadow:0 -4px 16px rgba(0,0,0,0.08);">
    <div style="flex:1;">
        <div style="font-size:0.72rem; color:#999; line-height:1;">Total</div>
        <div style="font-size:1.1rem; font-weight:800; color:var(--core-secondary);"><?=Utils::formatPrice($stats['total_con_descuento'] ?? $stats['total'])?></div>
    </div>
    <button class="btn-ali-primary" onclick="continueToPayment()">Ir a Pagar</button>
</div>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>
<script>
window.addEventListener('scroll', function() {
    const cta = document.getElementById('stickyPayCta');
    if(window.innerWidth <= 991) { cta.style.display = window.scrollY > 180 ? 'flex' : 'none'; }
});
if(window.innerWidth <= 991) document.getElementById('stickyPayCta').style.display = 'flex';

// Helper: open address modal, auto-going to new-form if no saved addresses exist
function openAddressOrFormModal() {
    const hasSavedAddresses = document.querySelector('.mgr-addr-card') || document.querySelector('.saved-addr-pill');
    if (!hasSavedAddresses) {
        // No saved addresses — jump straight to the add form
        showAddrList(); // ensure panel state is reset
        const m = new bootstrap.Modal(document.getElementById('addressModal'));
        m.show();
        document.getElementById('addressModal').addEventListener('shown.bs.modal', function onShown() {
            this.removeEventListener('shown.bs.modal', onShown);
            showAddAddressForm();
        });
    } else {
        openAddressManagerModal();
    }
    // Scroll address section into view
    const addrSection = document.getElementById('section-address');
    if (addrSection) addrSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Auto-open address modal if redirected after saving a new address
document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('openAddrModal') === '1') {
        // Clean the URL without reload
        history.replaceState(null, '', window.location.pathname);
        // Open modal (the shown.bs.modal listener inside openAddressManagerModal will auto-select)
        openAddressManagerModal();
    }
    // Auto-open form if user has NO addresses at all (first visit to checkout)
    const noAddressState = document.getElementById('noAddressEmptyState');
    if (noAddressState) {
        // Small delay so the page renders first
        setTimeout(() => openAddressOrFormModal(), 400);
    }
});

// ── Coupon toggle ───────────────────────────────────────────
function toggleCouponInput() {
    const row = document.getElementById('couponInputRow');
    const arrow = document.getElementById('couponArrow');
    if (!row) return;
    const isOpen = row.style.display !== 'none';
    row.style.display = isOpen ? 'none' : 'block';
    if (arrow) arrow.style.transform = isOpen ? '' : 'rotate(90deg)';
}

// ── Address manager modal ────────────────────────────────────
function openAddressManagerModal() {
    showAddrList();
    let m = new bootstrap.Modal(document.getElementById('addressModal'));
    m.show();
    // Auto-select principal or first card
    document.getElementById('addressModal').addEventListener('shown.bs.modal', function onShown() {
        this.removeEventListener('shown.bs.modal', onShown);
        // Try the one marked principal first, else pick the first card
        let target = document.querySelector('.mgr-addr-card[data-principal="1"]')
                  || document.querySelector('.mgr-addr-card');
        if (target) target.click();
    });
}

function showAddrList() {
    document.getElementById('addrPanelList').style.display = 'block';
    document.getElementById('addrPanelForm').style.display = 'none';
    document.getElementById('addrModalTitle').textContent = 'Mis direcciones de entrega';
    const btnBack = document.getElementById('addrBtnBack');
    const btnSave = document.getElementById('addrBtnSave');
    if(btnBack) btnBack.style.display = 'none';
    if(btnSave) btnSave.style.display = 'none';
}

function showAddAddressForm() {
    // Clear fields
    ['edit_addr_id','dni_comprador','nombre_destinatario','telefono','direccion','localidad','provincia'].forEach(id => {
        const el = document.getElementById(id);
        if(el) el.value = '';
    });
    document.getElementById('addrModalTitle').textContent = 'Agregar nueva dirección';
    document.getElementById('addrPanelList').style.display = 'none';
    document.getElementById('addrPanelForm').style.display = 'block';
    document.getElementById('addrBtnBack').style.display = 'inline-block';
    document.getElementById('addrBtnSave').style.display = 'inline-block';
}

function editAddressInManager(id, nombre, tel, dir, ciudad, prov, dni) {
    document.getElementById('edit_addr_id').value = id;
    document.getElementById('dni_comprador').value = dni || '';
    document.getElementById('nombre_destinatario').value = nombre;
    document.getElementById('telefono').value = tel;
    document.getElementById('direccion').value = dir;
    document.getElementById('localidad').value = ciudad;
    document.getElementById('provincia').value = prov;
    document.getElementById('addrModalTitle').textContent = 'Editar dirección';
    document.getElementById('addrPanelList').style.display = 'none';
    document.getElementById('addrPanelForm').style.display = 'block';
    document.getElementById('addrBtnBack').style.display = 'inline-block';
    document.getElementById('addrBtnSave').style.display = 'inline-block';
}

function selectAddressFromManager(cardEl, id, nombre, tel, dir, ciudad, prov, dni) {
    // Highlight selected card inside modal
    document.querySelectorAll('.mgr-addr-card').forEach(c => {
        c.style.borderColor = '#eee';
        c.style.background = '#fafafa';
        const dot = c.querySelector('.mgr-radio-dot');
        const ring = c.querySelector('.mgr-radio');
        if(dot) dot.style.display = 'none';
        if(ring) ring.style.borderColor = '#ccc';
    });
    // Highlight this card
    cardEl.style.borderColor = 'var(--core-secondary)';
    cardEl.style.background = '#f0f6ff';
    const dot = cardEl.querySelector('.mgr-radio-dot');
    const ring = cardEl.querySelector('.mgr-radio');
    if(dot) dot.style.display = 'block';
    if(ring) ring.style.borderColor = 'var(--core-secondary)';

    // Update main page shipping summary
    const sumName = document.getElementById('sum-name');
    const sumAddr = document.getElementById('sum-address');
    if(sumName) sumName.innerHTML = nombre + ' <span style="font-weight:400;color:#555;margin-left:8px;">Celular: ' + tel + '</span>';
    if(sumAddr) sumAddr.innerHTML = dir + '<br>' + ciudad + ', ' + prov;

    // Store for payment
    window.tempOverrideAddress = { dni, nombre, tel, prov, ciudad, dir };

    // Update main page summary (modal stays open; user closes with Cerrar)
    const shContent = document.getElementById('shippingContent');
    const shSummary = document.getElementById('shippingSummary');
    if(shContent) shContent.style.display = 'none';
    if(shSummary) shSummary.style.display = 'block';
}</script>

<!-- ══ MERCADO PAGO CUSTOM CSS OVERRIDES ═════════════════════ -->
<style>
/* Ocultar el campo DNI y colapsar todo el espaciado remanente en MercadoPago */
#paymentBrick_container section:has(label[for="DOCUMENT"]),
#paymentBrick_container label[for="DOCUMENT"],
#paymentBrick_container label[for="DOCUMENT"] + div {
    display: none !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    opacity: 0 !important;
}

/* Reducir espacio debajo de Nombre del Titular */
#paymentBrick_container div:has(label[for="HOLDER_NAME"]) {
    margin-bottom: 8px !important;
    padding-bottom: 0 !important;
}

/* Matar espaciado inferior excesivo de los contenedores de tarjeta de MP */
#paymentBrick_container .form-inputs-XXOP_G,
#paymentBrick_container [class^="form-inputs-"],
#paymentBrick_container .mp-checkout-bricks__container-3L6NWd,
#paymentBrick_container [class*="__container-"] {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

#paymentBrick_container .mp-checkout-bricks__payment-option-2cjMjK,
#paymentBrick_container [class*="__payment-option-"] {
    padding-bottom: 4px !important;
    margin-bottom: 0 !important;
}

#paymentBrick_container form,
#paymentBrick_container [class*="fade-wrapper"] {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}
/* Textos de cabecera de MercadoPago "Medios de pago" y títulos */
#paymentBrick_container h1 {
    font-size: 1.05rem !important; /* Aumentado a pedido */
    margin-top: 8px !important;
    margin-bottom: 10px !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    line-height: 1.1 !important;
}

#paymentBrick_container h2, 
#paymentBrick_container h3, 
#paymentBrick_container h4, 
#paymentBrick_container h5,
#paymentBrick_container h6,
#paymentBrick_container [class*="__title"] {
    font-size: 0.85rem !important;
    margin-bottom: 2px !important;
    line-height: 1 !important;
}

/* Textos "Tarjeta de crédito" */
#paymentBrick_container p[aria-label="Tarjeta de crédito"],
#paymentBrick_container [class*="__selector-text-container"] p,
#paymentBrick_container [class*="__selector-text-container"] span {
    font-size: 0.72rem !important;
    line-height: 1.1 !important;
    margin-bottom: 0 !important;
}

#paymentBrick_container [class*="selector-"] {
    min-height: auto !important;
    padding-top: 6px !important;
    padding-bottom: 6px !important;
}

#paymentBrick_container .mp-checkout-bricks__payment-options-_ANPQa,
#paymentBrick_container [class*="__payment-options-"] {
    margin-top: 6px !important;
}

/* Re-balancear margen de las banderas de tarjetas (Visa, Mastercard, etc) */
#paymentBrick_container .mp-checkout-bricks__flags-2AkhJK,
#paymentBrick_container [class*="__flags-"] {
    margin-top: -6px !important; 
    margin-bottom: 10px !important;
}
</style>

<!-- ══ SCRIPTS ════════════════════════════════════════════════ -->
<script>
// Initialize the active address data from PHP so JS always knows what's selected (including DNI)
window.tempOverrideAddress = <?= $address_saved ? json_encode([
    'dni' => $address_saved->dni ?? '',
    'nombre' => $address_saved->nombre_destinatario,
    'tel' => $address_saved->telefono,
    'prov' => $address_saved->provincia,
    'ciudad' => $address_saved->ciudad,
    'dir' => $address_saved->direccion
]) : 'null' ?>;

// ── Field validation ──────────────────────────────────────────
function showFieldError(inputId, errorId) {
    const input = document.getElementById(inputId);
    const err   = document.getElementById(errorId);
    if(!input || !err) return;
    input.classList.add('is-invalid');
    err.classList.add('visible');
    input.addEventListener('input', function fix() {
        if(input.value.trim()) {
            input.classList.remove('is-invalid');
            err.classList.remove('visible');
            input.removeEventListener('input', fix);
        }
    });
}

// ── Fill form from saved address ──────────────────────────────
function fillAddressForm(nombre, tel, dir, ciudad, prov, cp, el) {
    document.getElementById('nombre_destinatario').value = nombre;
    document.getElementById('telefono').value = tel;
    document.getElementById('direccion').value = dir;
    document.getElementById('localidad').value = ciudad;
    document.getElementById('provincia').value = prov;
    const cb = document.getElementById('guardar_direccion');
    if(cb) cb.checked = false;
    document.querySelectorAll('.saved-addr-pill').forEach(p => p.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('nombre_destinatario').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ── Continue to payment → open modal ─────────────────────────
let brickRendered = false;

function editShipping() {
    // Hide payment step
    let stepPayment = document.getElementById('stepPayment');
    stepPayment.classList.add('step-inactive');
    document.getElementById('headerPayment').style.marginBottom = '0';
    document.getElementById('paymentContent').style.display = 'none';
    
    // Restore shipping step
    document.getElementById('shippingSummary').style.display = 'none';
    document.getElementById('shippingContent').style.display = 'block';
    
    // Restore step indicator
    let numShip = document.getElementById('numShipping');
    numShip.classList.remove('completed');
    numShip.innerHTML = '2';
    
    // Destroy brick to re-init with new edits when they continue
    if(window.paymentBrickController) {
        window.paymentBrickController.unmount();
        brickRendered = false;
    }
}

function showNewAddressForm() {
    let m = new bootstrap.Modal(document.getElementById('addressModal'));
    m.show();
}

function cancelNewAddressForm() {
    bootstrap.Modal.getInstance(document.getElementById('addressModal'))?.hide();
}

function selectSavedAddress(element) {
    document.querySelectorAll('.saved-addr-pill').forEach(el => {
        el.classList.remove('selected');
        el.style.borderColor = 'transparent';
        el.style.background = '#f9f9f9';
        let innerDot = el.querySelector('.inner-dot');
        if(innerDot) innerDot.style.display = 'none';
    });
    element.classList.add('selected');
    element.style.borderColor = 'var(--core-secondary)';
    element.style.background = '#f4faff';
    let innerDot = element.querySelector('.inner-dot');
    if(innerDot) innerDot.style.display = 'block';
}

// Initial stylings for saved addresses
document.querySelectorAll('.saved-addr-pill').forEach(el => {
    el.style.background = '#f9f9f9';
    if(el.classList.contains('selected')) {
        selectSavedAddress(el);
    }
});

function editShipping() {
    // Restore shipping step
    document.getElementById('shippingSummary').style.display = 'none';
    document.getElementById('shippingContent').style.display = 'block';
    
    // Restore shipping step header
    let numShip = document.getElementById('step1Num');
    numShip.innerHTML = '2';
    numShip.style.background = 'transparent';
    numShip.style.borderColor = '#000';
    numShip.style.color = '#000';
    document.getElementById('btnEditShipping').style.display = 'none';
    
    // Destroy brick to re-init with new edits when they continue via the Modal
    if(window.paymentBrickController) {
        window.paymentBrickController.unmount();
        brickRendered = false;
    }
    
    // Hide Modal if open
    let modalEl = document.getElementById('payModal');
    let modalInstance = bootstrap.Modal.getInstance(modalEl);
    if(modalInstance) modalInstance.hide();
}

async function saveNewAddressAndSelect() {
    let dni    = document.getElementById('dni_comprador').value.trim();
    let nombre = document.getElementById('nombre_destinatario').value.trim();
    let tel    = document.getElementById('telefono').value.trim();
    let prov   = document.getElementById('provincia').value.trim();
    let ciudad = document.getElementById('localidad').value.trim();
    let dir    = document.getElementById('direccion').value.trim();

    let valid = true;
    if(!dni || (dni.length !== 8 && dni.length !== 9)) { showFieldError('dni_comprador','err-dni'); valid=false; }
    if(!nombre) { showFieldError('nombre_destinatario','err-nombre_destinatario'); valid=false; }
    if(!tel)    { showFieldError('telefono','err-telefono'); valid=false; }
    if(!prov)   { showFieldError('provincia','err-provincia'); valid=false; }
    if(!ciudad) { showFieldError('localidad','err-localidad'); valid=false; }
    if(!dir)    { showFieldError('direccion','err-direccion'); valid=false; }
    if(!valid) return;

    let btn = document.getElementById('addrBtnSave');
    let originalText = btn.innerHTML;
    btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid #fff;border-top-color:transparent;border-radius:50%;animation:spin 0.7s linear infinite;vertical-align:middle;margin-right:6px;"></span>Guardando...';
    btn.disabled = true;

    try {
        let res = await fetch('<?=base_url?>storeaddress/saveAjax', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                dni_comprador: dni,
                nombre_destinatario: nombre,
                telefono: tel,
                provincia: prov,
                localidad: ciudad,
                direccion: dir,
                guardar_direccion: true  // always save
            })
        });

        let json = await res.json();

        if (json.success) {
            // Reload the page and re-open the address modal with the new address selected
            window.location.href = '<?=base_url?>storeorder/hacer?openAddrModal=1';
        } else {
            alert('Error al guardar la dirección. Inténtalo de nuevo.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    } catch(e) {
        console.error('Error saving address', e);
        alert('Ocurrió un error de red. Inténtalo de nuevo.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

async function continueToPayment() {
    // ── Fast path: Selected saved card ─────────────────────────────────────────
    if (selectedSavedCardId) {
        // Make sure we have a shipping address
        if (!window.tempOverrideAddress) {
            let selectedAddrPill = document.querySelector('.saved-addr-pill.selected');
            if (selectedAddrPill) {
                window.tempOverrideAddress = {
                    nombre: selectedAddrPill.dataset.nombre,
                    tel:    selectedAddrPill.dataset.tel,
                    prov:   selectedAddrPill.dataset.pro,
                    ciudad: selectedAddrPill.dataset.ciu,
                    dir:    selectedAddrPill.dataset.dir,
                    dni:    selectedAddrPill.dataset.savedDni || ''
                };
            } else {
                // No address — open the address/form modal automatically
                openAddressOrFormModal();
                return;
            }
        }
        showCvvModal(selectedSavedCardId);
        return;
    }
    // ── Normal path (no saved card selected): open full Brick modal ───────────

    if (!window.tempOverrideAddress) {
        // Fallback if somehow there's no default and they didn't pick from the modal
        let selectedCard = document.querySelector('.saved-addr-pill.selected');
        if (selectedCard) {
            window.tempOverrideAddress = {
                nombre: selectedCard.dataset.nombre,
                tel:    selectedCard.dataset.tel,
                prov:   selectedCard.dataset.pro,
                ciudad: selectedCard.dataset.ciu,
                dir:    selectedCard.dataset.dir,
                dni:    selectedCard.dataset.savedDni || ''
            };
        } else {
            // No address — open address modal or form automatically
            openAddressOrFormModal();
            return;
        }
    }

    let { dni, nombre, tel, prov, ciudad, dir } = window.tempOverrideAddress;

    // Background: persist address to session (fast, no spinner needed)
    fetch('<?=base_url?>storeaddress/saveAjax', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                dni_comprador: dni,
                nombre_destinatario: nombre,
                telefono: tel,
                provincia: prov,
                localidad: ciudad,
                direccion: dir,
                guardar_direccion: false
            })
        }).catch(e => console.error('Error saving session intent', e));
    
    // Populate and show read-only summary inline (optional but good for context behind the modal)
    document.getElementById('sum-name').innerHTML = nombre + ' <span style="font-weight:400; color:#555; margin-left:8px;">Celular: ' + tel + '</span>';
    document.getElementById('sum-address').innerHTML = dir + '<br>' + ciudad + ', ' + prov;
    
    document.getElementById('shippingContent').style.display = 'none';
    document.getElementById('shippingSummary').style.display = 'block';
    
    let btnEdit = document.getElementById('btnEditShipping');
    if(btnEdit) btnEdit.style.display = 'inline-block';
    
    // Set Modal Address Text
    document.getElementById('payModalAddrText').innerHTML = '<strong>' + nombre + '</strong> · ' + dir + ', ' + ciudad + ', ' + prov;

    // Show Modal
    let payModalEl = document.getElementById('payModal');
    let modalInstance = bootstrap.Modal.getInstance(payModalEl);
    if (!modalInstance) {
        modalInstance = new bootstrap.Modal(payModalEl);
    }
    modalInstance.show();

    // Force hide MP elements robustly as they render
    const observer = new MutationObserver(() => {
        let docLabel = document.querySelector('label[for="DOCUMENT"]');
        if (docLabel) {
            let section = docLabel.closest('section');
            if (section) {
                section.style.display = 'none';
                section.style.height = '0';
                section.style.margin = '0';
                section.style.padding = '0';
                section.style.border = 'none';
            }
        }
        
        // Remove excess padding from the MP form container 
        let mpForm = document.querySelector('.form-inputs-XXOP_G') || document.querySelector('[class^="form-inputs-"]');
        if (mpForm) {
            mpForm.style.paddingBottom = '0px';
            mpForm.style.marginBottom = '0px';
        }
        let mpOptions = document.querySelector('.mp-checkout-bricks__payment-option-2cjMjK') || document.querySelector('[class*="__payment-option-"]');
        if (mpOptions) {
            mpOptions.style.paddingBottom = '4px';
        }
    });
    observer.observe(document.getElementById('paymentBrick_container'), { childList: true, subtree: true });

    // Lazy-render the MP Brick inside Modal
    if(!brickRendered) {
        brickRendered = true;
        
        // Remove old brick if it exists (prevents already initialized error)
        if(window.paymentBrickController) { window.paymentBrickController.unmount(); }
        
        renderPaymentBrick(bricksBuilder);
    }
}

function closePayModal() {
    bootstrap.Modal.getInstance(document.getElementById('payModal'))?.hide();
}

// ── Wallet: Load saved cards into the checkout page on load ──────────────────
const CARD_BRAND_SVG = {
    visa: `<svg viewBox="0 0 48 32" width="27" height="20" style="border-radius:3px;border:1px solid #eee;"><rect width="48" height="32" fill="#1a1f71"/><text x="6" y="22" font-family="Arial" font-weight="900" font-size="13" fill="white">VISA</text></svg>`,
    master: `<svg viewBox="0 0 48 32" width="27" height="20" style="border-radius:3px;"><rect width="48" height="32" fill="#252525"/><circle cx="17" cy="16" r="10" fill="#eb001b"/><circle cx="31" cy="16" r="10" fill="#f79e1b"/><path d="M24 8.3a10 10 0 0 1 0 15.4A10 10 0 0 1 24 8.3z" fill="#ff5f00"/></svg>`,
    amex: `<svg viewBox="0 0 48 32" width="27" height="20" style="border-radius:3px;border:1px solid #eee;"><rect width="48" height="32" fill="#007bc1"/><text x="4" y="21" font-family="Arial" font-weight="900" font-size="9.5" fill="white">AMEX</text></svg>`,
    diners: `<svg viewBox="0 0 48 32" width="27" height="20" style="border-radius:3px;border:1px solid #eee;"><rect width="48" height="32" fill="#004b87"/><text x="4" y="21" font-family="Arial" font-weight="700" font-size="8" fill="white">DINERS</text></svg>`,
    default: `<svg viewBox="0 0 48 32" width="27" height="20" style="border-radius:3px;border:1px solid #eee;"><rect width="48" height="32" fill="#f4f4f4"/><rect x="4" y="8" width="40" height="5" rx="1" fill="#ccc"/><rect x="4" y="18" width="16" height="3" rx="1" fill="#ccc"/></svg>`,
};

let savedCardsData = [];
let selectedSavedCardId = null;

async function loadSavedCardsCheckout() {
    const list = document.getElementById('savedCardsCheckoutList');
    if (!list) return;
    try {
        const res  = await fetch('<?=base_url?>storepayment/getCards');
        const data = await res.json();
        savedCardsData = data.cards || [];
        if (savedCardsData.length === 0) { list.style.display = 'none'; return; }

        list.innerHTML = '';
        savedCardsData.forEach((card, idx) => {
            const brand = card.payment_method?.id || 'default';
            const svg   = CARD_BRAND_SVG[brand] ?? CARD_BRAND_SVG.default;
            const last4 = card.last_four_digits || '????';
            const exp   = card.expiration_month + '/' + String(card.expiration_year).slice(-2);
            const row   = document.createElement('div');
            row.id = 'ckCard_' + card.id;
            row.dataset.cardId = card.id;
            row.style.cssText = 'display:flex;align-items:center;gap:14px;cursor:pointer;padding:10px 0;border-bottom:1px solid #f5f5f5;transition:background 0.1s;';
            row.innerHTML = `
                <input type="radio" name="payment_method" id="radio_ck_${card.id}" style="accent-color:var(--core-secondary);width:20px;height:20px;cursor:pointer;flex-shrink:0;">
                <label for="radio_ck_${card.id}" style="display:flex;align-items:center;gap:10px;cursor:pointer;flex:1;margin:0;">
                    ${svg}
                    <div>
                        <div style="font-weight:700;font-size:0.85rem;color:#333;">···· ${last4}</div>
                        <div style="font-size:0.66rem;color:#999;">Vence ${exp}</div>
                    </div>
                </label>
                <button onclick="deleteSavedCard('${card.id}', event)" title="Eliminar" style="background:none;border:none;cursor:pointer;padding:2px 4px;color:#ccc;display:flex;align-items:center;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                </button>`;
            row.addEventListener('click', function(e) {
                if (e.target.closest('button')) return; // ignore trash
                selectSavedCard(card.id);
            });
            list.appendChild(row);
        });

        // Auto-select the last card (most recently added)
        const lastCard = savedCardsData[savedCardsData.length - 1];
        if (lastCard) selectSavedCard(lastCard.id);

    } catch(e) {
        console.error('Wallet load error', e);
    }
}

function selectSavedCard(cardId) {
    selectedSavedCardId = cardId;
    // Deselect add-new-card radio
    const addNew = document.getElementById('radioCard');
    if (addNew) addNew.checked = false;
    // Select this card's radio
    const radioEl = document.getElementById('radio_ck_' + cardId);
    if (radioEl) radioEl.checked = true;
}

function selectAddNewCard() {
    selectedSavedCardId = null;
    // Deselect all saved card radios
    document.querySelectorAll('[id^="radio_ck_"]').forEach(r => r.checked = false);
    // Call original payment flow
    continueToPayment();
}

async function deleteSavedCard(cardId, event) {
    event.stopPropagation();
    if (!confirm('\u00bfEliminar esta tarjeta?')) return;
    const pill = document.getElementById('ckCard_' + cardId);
    if (pill) pill.style.opacity = '0.4';
    try {
        const res  = await fetch('<?=base_url?>storepayment/deleteCard', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ card_id: cardId })
        });
        const data = await res.json();
        if (data.success) {
            pill?.remove();
            savedCardsData = savedCardsData.filter(c => c.id != cardId);
            if (selectedSavedCardId == cardId) selectedSavedCardId = null;
        } else {
            if (pill) pill.style.opacity = '1';
            alert('No se pudo eliminar la tarjeta. Int\u00e9ntalo de nuevo.');
        }
    } catch(e) {
        if (pill) pill.style.opacity = '1';
    }
}

document.addEventListener('DOMContentLoaded', loadSavedCardsCheckout);


// DNI Auto-fill Logic
document.getElementById('dni_comprador').addEventListener('input', async function(e) {
    let dni = e.target.value.replace(/\D/g, ''); // Solo números
    e.target.value = dni;
    
    if(dni.length === 8) {
        let inputEl = e.target;
        let originalBg = inputEl.style.background;
        inputEl.style.background = '#eef6ff'; // Indicador de carga sutil
        
        try {
            let res = await fetch("<?=base_url?>storeapi/consultadni?dni=" + dni);
            let json = await res.json();
            if(json.success && json.nombre_completo) {
                document.getElementById('nombre_destinatario').value = json.nombre_completo;
            }
        } catch(err) {
            console.error('Error consultando DNI', err);
        }
        inputEl.style.background = originalBg;
    }
});
</script>

<!-- ══ MERCADO PAGO SDK ═════════════════════════════════════════ -->
<script src="https://sdk.mercadopago.com/js/v2"></script>
<script>
const mp = new MercadoPago('TEST-ccce4761-51a8-4181-ab47-aee265a1d906', { locale: 'es-PE' });
const bricksBuilder = mp.bricks();

const renderPaymentBrick = async (bricksBuilder) => {
    let dni_val = window.tempOverrideAddress?.dni || '';
    
    // MP SDK strictly validates DNI length (must be 8 in PE). 
    // If user is testing with 9 digits, we inject a safe placeholder to MP to avoid SDK block,
    // but we use their real 9-digit DNI when saving to our own DB in onSubmit.
    const mp_safe_dni = (dni_val.length === 8) ? dni_val : '12345678';

    const settings = {
        initialization: {
            amount: <?= (float) ($stats['total_con_descuento'] ?? $stats['total']) ?>,
            payer: { 
                email: '<?=$_SESSION['identity']->email?>',
                entityType: 'individual',
                // Pass the MP customer id so the brick natively shows saved cards
                <?php if(!empty($_SESSION['identity']->mp_customer_id)): ?>
                id: '<?=htmlspecialchars($_SESSION['identity']->mp_customer_id)?>',
                <?php endif; ?>
                identification: {
                    type: 'DNI',
                    number: mp_safe_dni
                }
            },
        },
        customization: {
            paymentMethods: { creditCard:"all" },
            visual: { 
                style: { 
                    theme: 'default'
                },
                buttonLabel: 'Guardar y confirmar'
            }
        },
        callbacks: {
            onReady: () => {
                // SDK renders button via Svelte, buttonLabel prop is ignored — override it via DOM
                const container = document.getElementById('paymentBrick_container');
                const tryReplace = () => {
                    const span = container?.querySelector('button[type="submit"] span');
                    if (span) { span.textContent = 'Guardar y confirmar'; }
                    else { setTimeout(tryReplace, 300); }
                };
                tryReplace();
            },
            onSubmit: ({ selectedPaymentMethod, formData }) => {
                // Pull actual buyer data from our stored address state
                const addr = window.tempOverrideAddress || {};
                const dni_comprador = addr.dni || '';
                const nombre_dest = addr.nombre || '';
                const telefono    = addr.tel || '';
                const provincia   = addr.prov || '';
                const localidad   = addr.ciudad || '';
                const direccion   = addr.dir || '';
                // Always save the card after successful payment (AliExpress style)
                const save_card = true;

                if(!dni_comprador||!nombre_dest||!telefono||!provincia||!localidad||!direccion){
                    alert("Error interno: Faltan datos de envío. Por favor selecciona una dirección nuevamente.");
                    return new Promise((resolve, reject) => reject());
                }

                const additionalData = { dni_comprador, nombre_dest, telefono, provincia, localidad, direccion };
                const payload = { ...formData, additional_data: additionalData, save_card };

                return new Promise((resolve, reject) => {
                    fetch("<?=base_url?>storepayment/process", {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify(payload)
                    })
                    .then(async (response) => {
                        const text = await response.text();
                        try {
                            const json = JSON.parse(text);
                            if(json.status === 'approved') { resolve(); window.location.href = json.redirect; }
                            else { reject(); showCheckoutError(json.message || 'Error del sistema de pago.'); }
                        } catch(e) { reject(); showCheckoutError("Error del servidor. Contacta soporte."); }
                    })
                    .catch((error) => { reject(); showCheckoutError("Error de red. Verifica tu conexión."); });
                });
            },
            onError: (error) => { console.error(error); },
        },
    };
    window.paymentBrickController = await bricksBuilder.create("payment","paymentBrick_container", settings);
};

function showCheckoutError(msg) {
    let t = document.getElementById('checkoutErrorToast');
    if(!t) {
        t = document.createElement('div');
        t.id = 'checkoutErrorToast';
        t.style.cssText = 'position:fixed;bottom:80px;left:50%;transform:translateX(-50%);z-index:9999;background:#f44336;color:#fff;padding:12px 24px;border-radius:4px;font-weight:700;box-shadow:0 4px 20px rgba(244,67,54,0.4);font-size:0.88rem;max-width:90vw;text-align:center;';
        document.body.appendChild(t);
    }
    t.textContent = '⚠ ' + msg;
    t.style.display = 'block';
    setTimeout(() => { t.style.display='none'; }, 5000);
}
</script>

<?php else: ?>
<!-- Unauthorized -->
<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:60vh; text-align:center; padding:40px 20px;">
    <div style="width:100px; height:100px; background:#f5f5f5; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:24px;">
        <i class="bi bi-shield-lock" style="font-size:2.5rem; color:#ccc;"></i>
    </div>
    <h2 style="font-weight:800; color:#333; margin-bottom:12px;">Acceso Requerido</h2>
    <p style="color:#888; margin-bottom:28px; max-width:420px;">Para procesar y asegurar tu compra necesitas iniciar sesión o crear una cuenta.</p>
    <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
        <button onclick="openAuthModal('login')" class="btn-ali-primary">Iniciar Sesión</button>
        <button onclick="openAuthModal('registro')" class="btn-ali-secondary" style="padding:12px 24px;">Crear Cuenta Gratis</button>
    </div>
</div>
<?php endif; ?>