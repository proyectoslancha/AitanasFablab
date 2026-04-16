<style>
/* ====== AliExpress Style Orders ====== */
body { background-color: #f5f5f5; }
.ali-orders-tabs {
    display: flex;
    gap: 24px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 24px;
    overflow-x: auto;
    white-space: nowrap;
    padding-bottom: 0;
}
.ali-tab {
    padding: 12px 0;
    font-weight: 600;
    color: #555;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
    text-decoration: none;
    font-size: 0.95rem;
}
.ali-tab:hover { color: var(--core-primary); }
.ali-tab.active {
    color: var(--core-primary);
    border-bottom-color: var(--core-secondary);
    font-weight: 800;
}
.ali-tab-form { display: none; }

.ali-order-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #eee;
    margin-bottom: 16px;
    overflow: hidden;
}
.ali-order-header {
    background: #fff;
    padding: 16px 24px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.ali-order-status {
    font-weight: 800;
    font-size: 1.15rem;
}
.ali-order-meta-info {
    font-size: 0.8rem;
    color: #555;
    text-align: right;
    line-height: 1.5;
}
.ali-order-shop-row {
    padding: 16px 24px 0 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 800;
    font-size: 0.95rem;
    color: #111;
}

.ali-order-content {
    display: flex;
    padding: 16px 24px 24px 24px;
    flex-wrap: wrap;
}
.ali-order-items-col {
    flex: 1;
    min-width: 300px;
    padding-right: 24px;
}
@media (min-width: 768px) {
    .ali-order-actions-col {
        border-left: 1px solid #f0f0f0;
        padding-left: 24px;
        width: 240px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
}
@media (max-width: 767px) {
    .ali-order-actions-col {
        width: 100%;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .ali-order-items-col { padding-right: 0; }
}

.ali-order-item {
    display: flex;
    gap: 16px;
    padding: 12px 0;
}
.ali-item-img {
    width: 80px; height: 80px;
    border-radius: 8px;
    background: #f9f9f9;
    object-fit: contain;
    border: 1px solid #eee;
    padding: 4px;
}
.ali-item-details { flex: 1; display: flex; flex-direction: column; }
.ali-item-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #222;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.3;
}
.ali-item-meta { font-size: 0.8rem; color: #888; margin-top: 4px; }
.ali-item-meta-delivery { font-size: 0.75rem; color: #27ae60; margin-top: 8px; font-weight: 600; }

.ali-item-price-wrap { text-align: right; min-width: 80px; }
.ali-item-price { font-weight: 800; color: #111; font-size: 1rem; }
.ali-item-qty { font-size: 0.85rem; color: #888; font-weight: 500; }

.ali-actions-total { font-weight: 800; color: #111; font-size: 1.15rem; margin-bottom: 12px; }
.ali-btn-stack {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
}
.ali-btn {
    padding: 10px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none !important;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    text-align: center;
}
.ali-btn-outline { background: #fff; border: 1px solid #ccc; color: #333 !important; }
.ali-btn-outline:hover { border-color: #333; color: #333 !important; }
.ali-btn-primary { background: var(--core-secondary); border: 1px solid var(--core-secondary); color: #ffffff !important; }
.ali-btn-primary:hover { filter: brightness(0.9); color: #ffffff !important; }
</style>

<div class="container py-4 pb-5" style="max-width: 1000px;">

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h1 class="display-6 fw-bold text-dark tracking-tight m-0">Mis <span style="color: var(--core-secondary);">Pedidos</span></h1>
</div>

<!-- ── FILTROS (TABS ALIEXPRESS) ─────────────────────────────────────────── -->
<?php 
// Accept filter from POST (if 'gestion' uses it) or GET (for users)
$current_filter = $_REQUEST['filtroEstado'] ?? ''; 
$tabs = [
    '' => 'Ver todo',
    'pending' => 'A pagar',
    'processing' => 'Procesando',
    'sended' => 'Enviado',
    'delivered' => 'Entregado',
    'cancelled' => 'Cancelados'
];
?>
<form id="filterForm" action="<?=base_url . (isset($gestion) ? 'pedido/gestion' : 'storeorder/mis_pedidos')?>" method="<?=isset($gestion) ? 'POST' : 'GET'?>" class="ali-tab-form">
    <input type="hidden" name="filtroEstado" id="filtroEstadoInput" value="<?=$current_filter?>">
    <?php if(isset($gestion)): ?>
    <div style="display:flex; gap:8px; margin-bottom:16px;">
        <input type="number" name="busquedaId" placeholder="Buscar ID de pedido..." class="form-control" style="max-width:250px; border-radius:3px;" value="<?=$_POST['busquedaId'] ?? ''?>">
        <button type="submit" class="ali-btn ali-btn-primary" style="width:auto; border-radius:3px;">Buscar <i class="bi bi-search ms-2"></i></button>
    </div>
    <?php endif; ?>
</form>

<div class="ali-orders-tabs">
    <?php foreach($tabs as $val => $label): ?>
    <a href="javascript:void(0)" class="ali-tab <?= ($current_filter === $val) ? 'active' : '' ?>" onclick="document.getElementById('filtroEstadoInput').value='<?=$val?>'; document.getElementById('filterForm').submit();">
        <?=$label?>
    </a>
    <?php endforeach; ?>
</div>

<!-- ── LISTA DE PEDIDOS ─────────────────────────────────────────────── -->
<?php if($pedidos->num_rows == 0): ?>
    <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-light my-4" style="min-height: 380px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 90px; height: 90px; color:#ccc;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        </div>
        <h4 class="text-dark fw-bolder mb-2">No hay pedidos</h4>
        <p class="text-muted mb-4" style="max-width: 400px;">No se encontraron pedidos con el estado seleccionado.</p>
        <a href="<?=base_url?>storeproduct/index" class="ali-btn ali-btn-primary px-5" style="width:auto;">Ir al Catálogo</a>
    </div>

<?php else: ?>
    
    <div style="display:flex; flex-direction:column; gap:16px;">
        
        <?php 
        $has_visible_orders = false;
        
        // 1. RENDER CART ITEMS AS "A PAGAR" IF FILTER MATCHES
        if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) >= 1 && ($current_filter === '' || $current_filter === 'pending')): 
            $has_visible_orders = true;
            $stats = Utils::statsCarrito();
        ?>
        <div class="ali-order-card" style="border: 1px solid var(--core-secondary);">
            <div class="ali-order-header">
                <div class="ali-order-status" style="color: var(--core-secondary);">A Pagar</div>
                <div class="ali-order-meta-info" style="color:var(--core-secondary); font-weight:600;">
                    Pago Pendiente - En tu carrito
                </div>
            </div>
            <div class="ali-order-shop-row">
                <span style="color:var(--core-secondary);">✓Choice</span> <span style="font-weight:400; color:#ccc; margin:0 4px;">|</span> AitanasFabLab Oficial >
            </div>
            <div class="ali-order-content">
                <div class="ali-order-items-col">
                    <?php 
                    $total_cart_items = 0;
                    foreach($_SESSION['carrito'] as $indice => $elemento): 
                        $prod = $elemento['producto'];
                        $total_cart_items += $elemento['unidades'];
                    ?>
                    <div class="ali-order-item">
                        <img src="<?=Utils::showImage($prod->imagen)?>" alt="Imagen" class="ali-item-img">
                        <div class="ali-item-details">
                            <div class="ali-item-title">
                                <span style="background:var(--core-primary); color:#fff; font-size:0.65rem; padding:1px 4px; border-radius:2px; vertical-align:middle; margin-right:4px;">Marca+</span>
                                <?=htmlspecialchars($prod->nombre)?>
                            </div>
                            <div class="ali-item-meta">
                                <?=htmlspecialchars($elemento['talla'] ?? 'Estándar')?>
                            </div>
                            <div class="ali-item-meta-delivery">Entrega rápida</div>
                        </div>
                        <div class="ali-item-price-wrap">
                            <div class="ali-item-price"><?=Utils::formatPrice($elemento['precio'])?></div>
                            <div class="ali-item-qty">x<?=$elemento['unidades']?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="ali-order-actions-col">
                    <div class="ali-actions-total">Total:<?=Utils::formatPrice($stats['total'])?></div>
                    <div class="ali-btn-stack">
                        <a href="<?=base_url?>storeorder/hacer" class="ali-btn ali-btn-primary">Pagar ahora</a>
                        <a href="<?=base_url?>storecart/index" class="ali-btn ali-btn-outline">Editar carrito</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php 
        // 2. RENDER DATABASE ORDERS
        while($ped = $pedidos->fetch_object()): 
            $is_cancelled = ($ped->estado === 'cancelled');
            
            // Map technical status to UI Tabs
            if($is_cancelled) { 
                $mapped_status = 'cancelled';
                $status_label = 'Cancelado'; $status_color = '#111'; 
            }
            elseif($ped->estado == 'confirm' || $ped->estado == 'preparation') { 
                $mapped_status = 'processing';
                if($ped->estado == 'confirm') { $status_label = 'Confirmado'; } else { $status_label = 'Procesando'; }
                $status_color = '#111'; 
            }
            elseif($ped->estado == 'ready' || $ped->estado == 'sended' || $ped->estado == 'outfordelivery') { 
                $mapped_status = 'sended';
                if($ped->estado == 'outfordelivery') { 
                    $status_label = 'En Reparto'; 
                } elseif($ped->estado == 'sended') {
                    $status_label = 'En tránsito'; 
                } else {
                    $status_label = 'Listo para envío'; 
                }
                $status_color = 'var(--core-primary)'; 
            }
            elseif($ped->estado == 'delivered') { 
                $mapped_status = 'delivered';
                $status_label = 'Entregado';
                $status_color = '#198754';
            }
            else { 
                $mapped_status = 'processing';
                $status_label = ucfirst($ped->estado); $status_color = '#111'; 
            }

            // Filter logic
            if(!empty($current_filter) && $mapped_status !== $current_filter) {
                continue;
            }
            $has_visible_orders = true;
            
            // Get order products
            $orderModel = new StoreOrder();
            $productos = $orderModel->getProductosByPedido($ped->id);
            $total_items = 0;
            $items_html = '';
        ?>
        <div class="ali-order-card">
            
            <!-- Exact AliExpress Header -->
            <div class="ali-order-header">
                <div class="ali-order-status" style="color: <?=$status_color?>;">
                    <?=$status_label?>
                </div>
                <div class="ali-order-meta-info">
                    <div style="color:#555;">Pedido efectuado el: <?=date('d M, Y', strtotime((string)$ped->created_at))?></div>
                    <div>
                        Nº de pedido: <?=$ped->id?> 
                        <a href="javascript:void(0)" onclick="navigator.clipboard.writeText('<?=$ped->id?>');alert('ID Copiado')" style="color:#3498db; text-decoration:none; margin-left:4px;">Copiar</a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="<?=base_url . (isset($gestion) ? 'pedido/detalle' : 'storeorder/detalle')?>?id=<?=$ped->id?>" style="color:#111; font-weight:700; text-decoration:none;">Detalles del pedido ></a>
                    </div>
                </div>
            </div>
            
            <div class="ali-order-shop-row">
                <span style="color:var(--core-secondary);">✓Choice</span> <span style="font-weight:400; color:#ccc; margin:0 4px;">|</span> AitanasFabLab Oficial >
            </div>
            
            <!-- Side by Side Content -->
            <div class="ali-order-content">
                <!-- Left Sidebar: Items list -->
                <div class="ali-order-items-col">
                    <?php while($prod = $productos->fetch_object()): 
                        $total_items += $prod->unidades;
                    ?>
                    <div class="ali-order-item">
                        <img src="<?=Utils::showImage($prod->imagen)?>" alt="Imagen" class="ali-item-img">
                        <div class="ali-item-details">
                            <div class="ali-item-title">
                                <span style="background:var(--core-primary); color:#fff; font-size:0.65rem; padding:1px 4px; border-radius:2px; vertical-align:middle; margin-right:4px;">Marca+</span>
                                <?=htmlspecialchars($prod->nombre)?>
                            </div>
                            <div class="ali-item-meta">
                                <?=htmlspecialchars($prod->talla ?? 'Estándar')?>
                            </div>
                            <div class="ali-item-meta-delivery">
                                Entrega rápida
                            </div>
                        </div>
                        <div class="ali-item-price-wrap">
                            <div class="ali-item-price"><?=Utils::formatPrice($prod->precio_unitario ?? $prod->precio)?></div>
                            <div class="ali-item-qty">x<?=$prod->unidades?></div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Right Sidebar: Total and Actions -->
                <div class="ali-order-actions-col">
                    <div class="ali-actions-total">Total:<?=Utils::formatPrice($ped->total)?></div>
                    
                    <div class="ali-btn-stack">
                        <?php if($mapped_status === 'processing'): ?>
                            <a href="<?=base_url?>storeorder/detalle?id=<?=$ped->id?>" class="ali-btn ali-btn-primary">Ver progreso</a>
                            <button class="ali-btn ali-btn-outline" onclick="alert('Contactar tienda (Demo)')">Contactar tienda</button>
                        <?php elseif($mapped_status === 'sended'): ?>
                            <?php if($ped->estado === 'delivered'): ?>
                                <a href="<?=base_url?>storeproduct/index" class="ali-btn ali-btn-primary">Volver a comprar</a>
                            <?php else: ?>
                                <button class="ali-btn ali-btn-primary" onclick="alert('Confirmar recepción (Demo)')">Confirmar recepción</button>
                            <?php endif; ?>
                            <a href="<?=base_url?>storeorder/detalle?id=<?=$ped->id?>" class="ali-btn ali-btn-outline">Rastrear pedido</a>
                        <?php elseif($mapped_status === 'cancelled'): ?>
                            <a href="<?=base_url?>storeproduct/index" class="ali-btn ali-btn-primary">Comprar de nuevo</a>
                            <button class="ali-btn ali-btn-outline" onclick="alert('Eliminar historial (Demo)')">Borrar</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
        </div>
        <?php endwhile; ?>
        
        <?php if(!$has_visible_orders): ?>
            <div class="text-center py-5 bg-white rounded-4 border border-light" style="min-height: 250px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; color:#ccc;">
                    <i class="bi bi-inbox fs-1"></i>
                </div>
                <h5 class="text-dark fw-bolder mb-1">Nada por aquí</h5>
                <p class="text-muted small">No tienes pedidos en este estado actualmente.</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

</div> <!-- End Container -->
