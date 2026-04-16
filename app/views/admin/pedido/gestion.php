<?php 
$page_title = "Gestión de Pedidos - Aitanas Fablab";

// Helper variables
$totales = [
    'confirm' => 0, 'preparation' => 0, 'ready' => 0, 
    'sended' => 0, 'outfordelivery' => 0, 'delivered' => 0, 'cancelled' => 0
];
$pedidos_arr = [];
while($p = $pedidos->fetch_object()) {
    $pedidos_arr[] = $p;
    if(isset($totales[$p->estado])) {
        $totales[$p->estado]++;
    }
}
?>

<div class="admin-page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-bag-check-fill text-primary me-2"></i>Gestión de Pedidos</h2>
        <p class="text-muted mb-0">Centro de trazabilidad, envíos y facturación.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary rounded-pill fw-bold px-4" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Imprimir Reporte
        </button>
    </div>
</div>

<!-- Search Bar -->
<div class="admin-card card border-0 shadow-sm rounded-3 p-3 mb-3">
    <div class="input-group">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input type="text" id="orderSearch" class="form-control border-start-0 shadow-none" 
               placeholder="Buscar por Nº pedido, destinatario, guia de envio..." autocomplete="off">
        <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('orderSearch').value=''; filterRows();">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
</div>

<!-- Filtros Rápidos (Tabs Bootstrap) -->
<ul class="nav nav-pills admin-tabs mb-4 gap-2" id="orderTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-all" type="button">Todos <span class="badge bg-dark ms-1" id="cnt-all"><?=count($pedidos_arr)?></span></button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-confirm" type="button">A Preparar <span class="badge bg-danger ms-1"><?=$totales['confirm']?></span></button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-processing" type="button">Procesando <span class="badge bg-secondary ms-1"><?=$totales['preparation'] + $totales['ready']?></span></button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-sended" type="button">Enviado <span class="badge bg-primary ms-1"><?=$totales['sended'] + $totales['outfordelivery']?></span></button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-delivered" type="button">Entregado <span class="badge bg-success ms-1"><?=$totales['delivered']?></span></button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold px-4 py-2" data-bs-toggle="pill" data-bs-target="#tab-cancelled" type="button">Cancelados <span class="badge bg-secondary ms-1"><?=$totales['cancelled']?></span></button>
    </li>
</ul>

<!-- Contenido -> Tabla Principal -->
<div class="admin-card card shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table admin-table mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Nº Pedido</th>
                    <th>Fecha</th>
                    <th>Destinatario</th>
                    <th>Total</th>
                    <th>Estado de Envío</th>
                    <th>Trazabilidad</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($pedidos_arr)): ?>
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted d-block mb-3 opacity-50"></i>
                        <h6 class="text-muted fw-semibold">No hay pedidos registrados</h6>
                        <p class="text-muted small mb-0">Los pedidos de tus clientes aparecerán aquí automáticamente.</p>
                    </td>
                </tr>
                <?php else: foreach($pedidos_arr as $p): 
                    // Extraer Destinatario (Asume formato: Nombre | Telf | Direccion)
                    $partes = explode('|', $p->direccion_envio);
                    $destinatario = trim($partes[0]);
                    if(empty($destinatario)) $destinatario = 'Cliente ID: '.$p->cliente_id;

                    // Mapeo Visual de Estado
                    if($p->estado == 'confirm') { 
                        $badge_class = 'badge bg-danger text-white'; $estado_txt = 'A Preparar'; $icon = 'bi-exclamation-circle';
                        $tab_class = 'row-confirm';
                    } elseif($p->estado == 'preparation') {
                        $badge_class = 'badge bg-warning text-dark'; $estado_txt = 'En Fabricación'; $icon = 'bi-tools';
                        $tab_class = 'row-processing';
                    } elseif($p->estado == 'ready') {
                        $badge_class = 'badge bg-info text-dark'; $estado_txt = 'Listo P/ Enviar'; $icon = 'bi-box-seam';
                        $tab_class = 'row-processing';
                    } elseif($p->estado == 'sended') {
                        $badge_class = 'badge bg-primary text-white'; $estado_txt = 'Enviado'; $icon = 'bi-truck';
                        $tab_class = 'row-sended';
                    } elseif($p->estado == 'outfordelivery') {
                        $badge_class = 'badge bg-purple text-white'; $estado_txt = 'En Reparto'; $icon = 'bi-bicycle';
                        $tab_class = 'row-sended';
                    } elseif($p->estado == 'delivered') {
                        $badge_class = 'badge bg-success text-white'; $estado_txt = 'Entregado'; $icon = 'bi-check-circle-fill';
                        $tab_class = 'row-delivered';
                    } elseif($p->estado == 'cancelled') {
                        $badge_class = 'badge bg-secondary text-white'; $estado_txt = 'Cancelado'; $icon = 'bi-x-circle';
                        $tab_class = 'row-cancelled';
                    } else {
                        $badge_class = 'badge bg-light text-dark'; $estado_txt = ucfirst($p->estado); $icon = 'bi-question-circle';
                        $tab_class = 'row-other';
                    }
                    
                    // Formatear Fecha
                    $fecha = date("d M, Y", strtotime($p->created_at));
                ?>
                <tr class="order-row <?=$tab_class?>">
                    <td class="ps-4">
                        <div class="fw-bolder text-dark">#<?= str_pad($p->id, 4, '0', STR_PAD_LEFT) ?></div>
                        <small class="text-muted"><i class="bi bi-credit-card me-1"></i>Pagado</small>
                    </td>
                    <td><span class="text-muted fw-medium"><?=$fecha?></span></td>
                    <td>
                        <div class="fw-bold text-dark"><i class="bi bi-person me-1 text-muted"></i><?=$destinatario?></div>
                    </td>
                    <td class="fw-bold text-primary">S/ <?= number_format($p->total, 2) ?></td>
                    <td>
                        <span class="<?=$badge_class?> rounded-pill px-3 py-2 fw-bold shadow-sm" style="letter-spacing:0.5px; font-size:0.75rem;">
                            <i class="bi <?=$icon?> me-1"></i> <?=$estado_txt?>
                        </span>
                    </td>
                    <td>
                        <?php if(!empty($p->envio_courier) || !empty($p->envio_tracking)): ?>
                            <div class="d-flex flex-column">
                                <?php if(!empty($p->envio_courier)): ?>
                                    <span class="badge bg-light text-dark border border-secondary mb-1 align-self-start"><i class="bi bi-building me-1"></i><?=$p->envio_courier?></span>
                                <?php endif; ?>
                                <?php if(!empty($p->envio_tracking)): ?>
                                    <small class="text-muted fw-bold d-flex align-items-center">
                                        <i class="bi bi-hash me-1"></i> <?=$p->envio_tracking?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span class="badge bg-light text-muted fw-normal px-2">— Sin asignar —</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <a href="<?= BASE_URL ?>/pedido/detalle?id=<?= $p->id ?>" class="btn btn-dark rounded-pill shadow-sm fw-bold px-3 py-1" style="font-size:0.85rem;" title="Gestionar y Actualizar Tracking">
                            Gestionar <i class="bi bi-arrow-right-short ms-1"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.bg-purple { background-color: #8b5cf6 !important; }
.admin-tabs .nav-link {
    background: #f8f9fa;
    color: #6c757d;
    border: 1px solid #e9ecef;
    transition: all 0.2s ease;
}
.admin-tabs .nav-link:hover {
    background: #e9ecef;
    color: #495057;
}
.admin-tabs .nav-link.active {
    background: var(--core-primary, #0d6efd);
    color: white;
    border-color: var(--core-primary, #0d6efd);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.order-row td { transition: opacity 0.15s; }
</style>

<script>
let currentTab = 'all';

function filterRows() {
    const search = document.getElementById('orderSearch').value.toLowerCase().trim();
    const rows = document.querySelectorAll('.order-row');
    
    rows.forEach(row => {
        const tabMatch = (currentTab === 'all') || row.classList.contains('row-' + currentTab);
        const text = row.textContent.toLowerCase();
        const searchMatch = !search || text.includes(search);
        row.style.display = (tabMatch && searchMatch) ? 'table-row' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Tab click
    document.querySelectorAll('#orderTabs .nav-link').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            currentTab = this.getAttribute('data-bs-target').replace('#tab-', '');
            filterRows();
        });
    });
    
    // Live search
    document.getElementById('orderSearch').addEventListener('input', filterRows);
});
</script>
