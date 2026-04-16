<style>
/* ====== AliExpress Style Details ====== */
body { background-color: #f5f5f5; }

.ali-det-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #eee;
    margin-bottom: 20px;
    overflow: hidden;
}

/* PREMIUM TRACKING TIMELINE — Brand palette */
.tracking-track {
    position: relative;
    background-color: #f0f0f0;
    height: 6px;
    display: flex;
    margin-bottom: 50px;
    margin-top: 30px;
    border-radius: 10px;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
}
.tracking-step {
    flex-grow: 1;
    width: 16.66%;
    margin-top: -16px;
    text-align: center;
    position: relative;
    z-index: 2;
}
.tracking-step .icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #e0e0e0;
    color: #bbb;
    font-size: 1.1rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.tracking-step .text {
    display: block;
    margin-top: 10px;
    font-size: 0.75rem;
    color: #999;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.4s ease;
}

/* Estado Activo: Dark/Primary */
.tracking-step.active .icon {
    border-color: var(--core-primary);
    background: var(--core-primary);
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: scale(1.1);
}
.tracking-step.active .text { color: var(--core-primary); font-weight: 800; }

/* Estado Completado: Secondary */
.tracking-step.done .icon {
    border-color: var(--core-secondary);
    background: var(--core-secondary);
    color: #fff;
}
.tracking-step.done .text { color: var(--core-secondary); }

/* Barra de progreso: Secondary gradient */
.tracking-bar {
    position: absolute; left: 0; top: 0; height: 100%;
    background: linear-gradient(90deg, var(--core-primary) 0%, var(--core-secondary) 100%);
    width: 0%;
    border-radius: 10px;
    transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1;
}

/* Shop and Item Row */
.ali-det-shop {
    padding: 16px 24px;
    border-bottom: 1px solid #f0f0f0;
    font-weight: 800;
    font-size: 0.95rem;
    color: #111;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ali-order-item {
    display: flex;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid #f9f9f9;
}
.ali-order-item:last-child { border-bottom: none; }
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
    font-size: 0.95rem;
    font-weight: 600;
    color: #222;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.3;
}
.ali-item-meta { font-size: 0.85rem; color: #888; margin-top: 4px; }
.ali-item-price-wrap { text-align: right; min-width: 90px; }
.ali-item-price { font-weight: 800; color: #111; font-size: 1.05rem; }
.ali-item-qty { font-size: 0.9rem; color: #888; font-weight: 500; }

.ali-btn {
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.ali-btn-outline { background: #fff; border: 1px solid #ccc; color: #333; }
.ali-btn-outline:hover { border-color: #333; color: #111;}
.ali-btn-primary { background: var(--core-secondary); border: 1px solid var(--core-secondary); color: #fff; }
.ali-btn-primary:hover { filter: brightness(0.9); color: #fff; }
.ali-btn-danger { background: #fff; border: 1px solid #e74c3c; color: #e74c3c; }
.ali-btn-danger:hover { background: #fdf5f4; color: #c0392b; }
</style>

<div class="container py-4 pb-5" style="max-width: 950px;">

    <!-- TOP BAR -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <a href="<?=base_url?>storeorder/mis_pedidos" class="text-dark text-decoration-none fw-bold d-flex align-items-center" style="font-size:1.1rem;">
            <i class="bi bi-arrow-left fs-4 me-2"></i> Mis Pedidos
        </a>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?=base_url?>storeorder/factura?id=<?=$pedido->id?>" target="_blank" class="ali-btn ali-btn-outline">
                <i class="bi bi-receipt"></i> Factura
            </a>
        </div>
    </div>
    
    <?php if (isset($pedido)): ?>

        <!-- 1. STATUS & STEPPER -->
        <?php if($pedido->estado != 'cancelled'): ?>
            <div class="ali-det-card p-4 p-md-5">
                <?php 
                    // Map statuses
                    if($pedido->estado == 'confirm') { $status_title = 'Confirmado'; $status_desc = 'Tu pedido ha sido recibido y está pendiente de inicio de preparación.'; $width = '10%';}
                    elseif($pedido->estado == 'preparation') { $status_title = 'Procesando'; $status_desc = 'El equipo está procesando y empaquetando tu pedido.'; $width = '30%';}
                    elseif($pedido->estado == 'ready') { $status_title = 'A enviar'; $status_desc = 'Tu pedido está empaquetado y listo para ser despachado.'; $width = '50%';}
                    elseif($pedido->estado == 'sended') { $status_title = 'Enviado / En tránsito'; $status_desc = 'Tu paquete está en camino hacia tu ciudad.'; $width = '70%';}
                    elseif($pedido->estado == 'outfordelivery') { $status_title = 'En Reparto'; $status_desc = 'Llegará hoy. El repartidor está en camino al domicilio indicado.'; $width = '90%';}
                    elseif($pedido->estado == 'delivered') { $status_title = 'Entregado'; $status_desc = '¡Tu pedido fue entregado exitosamente!'; $width = '100%';}
                    else { $status_title = ucfirst($pedido->estado); $status_desc = 'Estado actual: '.$pedido->estado; $width='0%';}
                    
                    $step_order_det = ['confirm','preparation','ready','sended','outfordelivery','delivered'];
                    $active_idx_det = array_search($pedido->estado, $step_order_det);
                ?>
                <div class="mb-4">
                    <h4 class="fw-bolder mb-1" style="color:var(--core-secondary);"><?=$status_title?></h4>
                    <p class="text-muted small fw-medium m-0" style="font-size:0.95rem;"><?=$status_desc?></p>
                </div>
                
                <div class="tracking-track">
                    <div class="tracking-bar" style="width: <?=$width?>;"></div>
                    
                    <div class="tracking-step <?= ($active_idx_det > 0) ? 'done' : (($active_idx_det === 0) ? 'active' : '') ?>">
                        <span class="icon"><i class="bi bi-receipt"></i></span>
                        <span class="text">Confirmado</span>
                    </div>
                    <div class="tracking-step <?= ($active_idx_det > 1) ? 'done' : (($active_idx_det === 1) ? 'active' : '') ?>">
                        <span class="icon"><i class="bi bi-box-seam"></i></span>
                        <span class="text">Procesando</span>
                    </div>
                    <div class="tracking-step <?= ($active_idx_det > 2) ? 'done' : (($active_idx_det === 2) ? 'active' : '') ?>">
                        <span class="icon"><i class="bi bi-bag-check"></i></span>
                        <span class="text">A Enviar</span>
                    </div>
                    <div class="tracking-step <?= ($active_idx_det > 3) ? 'done' : (($active_idx_det === 3) ? 'active' : '') ?>">
                        <span class="icon"><i class="bi bi-truck"></i></span>
                        <span class="text">Enviado</span>
                    </div>
                    <div class="tracking-step <?= ($active_idx_det > 4) ? 'done' : (($active_idx_det === 4) ? 'active' : '') ?>">
                        <span class="icon"><i class="bi bi-bicycle"></i></span>
                        <span class="text">En Reparto</span>
                    </div>
                    <div class="tracking-step <?= ($active_idx_det >= 5) ? 'active' : '' ?>">
                        <span class="icon"><i class="bi bi-house-check-fill"></i></span>
                        <span class="text">Entregado</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="ali-det-card p-4 p-md-5 bg-light border-0">
                <div class="d-flex align-items-center gap-4">
                    <i class="bi bi-x-circle-fill" style="color:#e74c3c; font-size:3rem;"></i>
                    <div>
                        <h4 class="fw-bolder mb-1 text-dark">Pedido Cancelado</h4>
                        <p class="text-muted fw-medium m-0">Este pedido fue cancelado. Comunícate con atención al cliente si tienes problemas.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 2. SHIPPING/LOGISTICS -->
        <div class="ali-det-card p-4 d-flex gap-4">
            <div class="mt-1"><i class="bi bi-geo-alt-fill fs-2" style="color:var(--core-secondary);"></i></div>
            <div>
                <h6 class="fw-bolder mb-2 text-dark">Dirección de entrega</h6>
                <div class="text-dark fw-bold mb-1" style="font-size:1.05rem;"><?= htmlspecialchars(($_SESSION['identity']->nombre ?? 'Cliente') . ' ' . ($_SESSION['identity']->apellidos ?? '')) ?></div>
                <div class="text-muted" style="line-height:1.6; max-width:600px;"><?= htmlspecialchars((string)($pedido->direccion_envio ?? 'No especificada')) ?></div>
            </div>
        </div>

        <!-- 3. STORE & PRODUCTS -->
        <div class="ali-det-card">
            <div class="ali-det-shop">
                <span style="color:var(--core-secondary);">✓Choice</span> <span style="font-weight:400; color:#ccc;">|</span> AitanasFabLab Oficial <i class="bi bi-chevron-right ms-1 text-muted"></i>
            </div>
            
            <div class="d-flex flex-column">
                <?php while ($producto = $productos->fetch_object()): ?>
                    <div class="ali-order-item">
                        <img src="<?=Utils::showImage($producto->imagen ?? '')?>" alt="Imagen" class="ali-item-img">
                        <div class="ali-item-details">
                            <div class="ali-item-title">
                                <span style="background:var(--core-primary); color:#fff; font-size:0.65rem; padding:1px 4px; border-radius:2px; vertical-align:middle; margin-right:4px;">Marca+</span>
                                <a href="<?=base_url?>storeproduct/ver?id=<?=$producto->id?>" class="text-dark text-decoration-none hover-text-primary"><?=htmlspecialchars((string)($producto->nombre ?? 'Producto'))?></a>
                            </div>
                            <?php if(!empty($producto->talla)): ?>
                                <div class="ali-item-meta">Variante: <?=htmlspecialchars((string)$producto->talla)?></div>
                            <?php endif; ?>
                            <div class="ali-item-meta" style="color:#27ae60; font-weight:600;"><i class="bi bi-lightning-charge-fill text-warning"></i> Entrega rápida</div>
                        </div>
                        <div class="ali-item-price-wrap">
                            <div class="ali-item-price"><?=Utils::formatPrice($producto->precio_unitario ?? $producto->precio ?? 0)?></div>
                            <div class="ali-item-qty">x<?=$producto->unidades ?? 1?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="p-4 bg-light border-top text-end">
                <div class="d-flex justify-content-end align-items-center mb-1 gap-4">
                    <span class="text-muted small fw-medium">Subtotal</span>
                    <span class="text-dark fw-bold" style="width:90px;"><?=Utils::formatPrice(($pedido->total ?? 0) - ($pedido->coste_envio ?? 0))?></span>
                </div>
                <div class="d-flex justify-content-end align-items-center mb-3 gap-4 border-bottom border-light pb-3">
                    <span class="text-muted small fw-medium">Envío</span>
                    <span class="text-dark fw-bold" style="width:90px;"><?=Utils::formatPrice($pedido->coste_envio ?? 0)?></span>
                </div>
                <div class="d-flex justify-content-end align-items-center gap-4">
                    <span class="text-dark fw-bolder fs-6">Total Pedido</span>
                    <span class="fw-bolder fs-4" style="color:var(--core-secondary); width:90px;"><?=Utils::formatPrice($pedido->total ?? 0)?></span>
                </div>
            </div>
        </div>

        <!-- 4. ORDER INFORMATION -->
        <div class="ali-det-card p-4">
            <h6 class="fw-bolder text-dark mb-4">Información del pedido</h6>
            <div class="d-flex flex-column gap-3 text-muted small">
                <div class="row">
                    <div class="col-4 col-sm-3 fw-medium">Nº de pedido:</div>
                    <div class="col-8 col-sm-9 text-dark fw-bold d-flex align-items-center gap-2">
                        <?= $pedido->id ?? 'N/A' ?> 
                        <a href="javascript:void(0)" onclick="navigator.clipboard.writeText('<?= $pedido->id ?? '' ?>');alert('ID Copiado');" class="text-decoration-none" style="color:#3498db;">Copiar</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-sm-3 fw-medium">Fecha del pedido:</div>
                    <div class="col-8 col-sm-9 text-dark fw-bold"><?=date('d M Y, H:i:s', strtotime((string)($pedido->created_at ?? 'now')))?></div>
                </div>
                <div class="row">
                    <div class="col-4 col-sm-3 fw-medium">Método de pago:</div>
                    <div class="col-8 col-sm-9 text-dark fw-bold"><?=strtoupper((string)($pedido->metodo_pago ?? 'N/A'))?></div>
                </div>
                <?php if(!empty($pedido->envio_courier)): ?>
                <div class="row">
                    <div class="col-4 col-sm-3 fw-medium">Empresa Courier:</div>
                    <div class="col-8 col-sm-9 fw-bold" style="color:var(--core-secondary);"><?= htmlspecialchars((string)$pedido->envio_courier) ?></div>
                </div>
                <?php endif; ?>
                <?php if(!empty($pedido->envio_tracking)): ?>
                <div class="row align-items-center">
                    <div class="col-4 col-sm-3 fw-medium">Nº de Seguimiento:</div>
                    <div class="col-8 col-sm-9 fw-bold d-flex align-items-center gap-2" style="color:var(--core-secondary);">
                        <?= htmlspecialchars((string)$pedido->envio_tracking) ?>
                        <a href="javascript:void(0)" onclick="navigator.clipboard.writeText('<?= htmlspecialchars((string)$pedido->envio_tracking) ?>');alert('Número de Rastreo copiado.');" class="ali-btn ali-btn-outline" style="padding:2px 8px; font-size:0.7rem;">Copiar Guía</a>
                    </div>
                </div>
                <?php endif; ?>
                <?php if(!empty($pedido->payment_id)): ?>
                <div class="row">
                    <div class="col-4 col-sm-3 fw-medium">ID Transacción:</div>
                    <div class="col-8 col-sm-9 text-dark fw-bold"><?= htmlspecialchars((string)$pedido->payment_id) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

    <?php endif; ?>

</div>
