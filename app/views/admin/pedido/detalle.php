<?php
$page_title = "Detalle Pedido #" . ($pedido->id ?? '—') . " - Admin";

// Status mapping
if($pedido->estado == 'confirm')           { $st_title='Confirmado';        $st_color='#e74c3c'; $st_icon='bi-receipt-cutoff'; $width='10%'; }
elseif($pedido->estado == 'preparation')   { $st_title='En Fabricación';    $st_color='#f39c12'; $st_icon='bi-tools';          $width='30%'; }
elseif($pedido->estado == 'ready')         { $st_title='Listo P/ Enviar';   $st_color='#17a2b8'; $st_icon='bi-box-seam';       $width='50%'; }
elseif($pedido->estado == 'sended')        { $st_title='Enviado / Tránsito';$st_color='#0d6efd'; $st_icon='bi-truck';          $width='70%'; }
elseif($pedido->estado == 'outfordelivery'){ $st_title='En Reparto';        $st_color='#8b5cf6'; $st_icon='bi-bicycle';        $width='90%'; }
elseif($pedido->estado == 'delivered')     { $st_title='Entregado';         $st_color='#198754'; $st_icon='bi-check-circle-fill';$width='100%';}
elseif($pedido->estado == 'cancelled')     { $st_title='Cancelado';         $st_color='#6c757d'; $st_icon='bi-x-circle';       $width='0%';  }
else                                        { $st_title=ucfirst($pedido->estado ?? ''); $st_color='#111'; $st_icon='bi-question'; $width='0%'; }

$step_order = ['confirm','preparation','ready','sended','outfordelivery','delivered'];
$active_idx = array_search($pedido->estado, $step_order);
$show_tracking = in_array($pedido->estado, ['sended','outfordelivery','delivered']);
$cancelled = ($pedido->estado === 'cancelled');

// Parse destinatario
$partes = explode('|', $pedido->direccion_envio ?? '');
$nombre_dest = trim($partes[0] ?? 'Destinatario');
$telefono_dest = trim($partes[1] ?? '—');
$address_dest = trim($partes[2] ?? $pedido->direccion_envio ?? '—');
?>

<!-- Page Header -->
<div class="admin-page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= BASE_URL ?>/pedido/gestion" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Volver a Pedidos
        </a>
        <div>
            <h2 class="mb-0"><i class="bi bi-bag-check-fill text-primary me-2"></i>Pedido #<?= str_pad($pedido->id, 4, '0', STR_PAD_LEFT) ?></h2>
            <p class="text-muted mb-0 small">Gestiona estado, tracking y detalle de envío.</p>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>/pedido/factura?id=<?= $pedido->id ?>" target="_blank" class="btn btn-outline-dark rounded-pill fw-bold px-4">
            <i class="bi bi-receipt me-1"></i> Ver Factura
        </a>
    </div>
</div>

<!-- Flash Message -->
<?php if(isset($_SESSION['admin_message'])): ?>
    <div class="alert alert-<?= $_SESSION['admin_msg_type'] ?> border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
        <i class="bi <?= $_SESSION['admin_msg_type'] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> fs-5"></i>
        <span><?= $_SESSION['admin_message'] ?></span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['admin_message'], $_SESSION['admin_msg_type']); ?>
<?php endif; ?>

<div class="row g-4">

    <!-- LEFT COLUMN: Status Management -->
    <div class="col-lg-7 d-flex flex-column gap-4">

        <!-- 1. Estado Actual -->
        <div class="admin-card card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-0 fw-bold d-flex justify-content-between align-items-center py-3 px-4" style="background:<?= $st_color ?>18;">
                <span><i class="bi <?= $st_icon ?> me-2" style="color:<?= $st_color ?>"></i> Estado del Pedido</span>
                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:<?= $st_color ?>; color:#fff; font-size:0.8rem;">
                    <?= $st_title ?>
                </span>
            </div>
            <div class="card-body px-4 pb-4 pt-3">

                <!-- Timeline Visual -->
                <?php if(!$cancelled): ?>
                <div class="position-relative mb-4 mt-2">
                    <div class="progress" style="height:6px; border-radius:10px; background:#e9ecef;">
                        <div class="progress-bar" style="width:<?= $width ?>; background:<?= $st_color ?>; border-radius:10px; transition:width 0.6s ease;"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <?php
                        $steps = [
                            ['confirm',         'bi-receipt-cutoff', 'Confirmado'],
                            ['preparation',     'bi-tools',          'Preparando'],
                            ['ready',           'bi-box-seam',       'A Enviar'],
                            ['sended',          'bi-truck',          'Enviado'],
                            ['outfordelivery',  'bi-bicycle',        'Reparto'],
                            ['delivered',       'bi-house-check-fill','Entregado'],
                        ];
                        foreach($steps as $idx => [$key, $icon, $label]):
                            $is_done   = ($active_idx !== false && $idx < $active_idx);
                            $is_active = ($active_idx !== false && $idx === $active_idx);
                            $color_dot = $is_done ? '#198754' : ($is_active ? $st_color : '#dee2e6');
                        ?>
                        <div class="d-flex flex-column align-items-center" style="flex:1;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-1 shadow-sm"
                                 style="width:32px;height:32px;background:<?= $color_dot ?>;border:2px solid <?= $color_dot ?>;">
                                <i class="bi <?= $icon ?>" style="font-size:0.8rem;color:<?= ($is_done || $is_active) ? '#fff' : '#adb5bd' ?>;"></i>
                            </div>
                            <small class="text-center fw-<?= $is_active ? 'bold' : 'medium' ?>" style="font-size:0.65rem;color:<?= $is_active ? $st_color : ($is_done ? '#198754' : '#adb5bd') ?>;line-height:1.2;"><?= $label ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Change State Form -->
                <form action="<?= BASE_URL ?>/pedido/estado" method="POST">
    <?= Utils::csrfField(); ?>
                    <input type="hidden" name="pedido_id" value="<?= $pedido->id ?>">
                    <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing:.8px;">Cambiar Estado</label>
                    <div class="input-group shadow-sm">
                        <select name="estado" id="adminEstadoSelect" class="form-select rounded-start-3 border fw-bold"
                                onchange="toggleTrackingFields(this.value)">
                            <option value="confirm"          <?= $pedido->estado=='confirm'?          'selected':'' ?>>⏳ Pendiente de preparación</option>
                            <option value="preparation"      <?= $pedido->estado=='preparation'?      'selected':'' ?>>🛠️ En fabricación / Preparando</option>
                            <option value="ready"            <?= $pedido->estado=='ready'?            'selected':'' ?>>📦 Listo para enviar</option>
                            <option value="sended"           <?= $pedido->estado=='sended'?           'selected':'' ?>>🚚 Enviado / En tránsito</option>
                            <option value="outfordelivery"   <?= $pedido->estado=='outfordelivery'?   'selected':'' ?>>🛵 En reparto (Motorizado)</option>
                            <option value="delivered"        <?= $pedido->estado=='delivered'?        'selected':'' ?>>✅ Entregado al cliente</option>
                            <option value="cancelled"        <?= $pedido->estado=='cancelled'?        'selected':'' ?>>❌ Cancelado</option>
                        </select>
                        <button type="submit" class="btn btn-dark fw-bold px-4">
                            <i class="bi bi-check2-circle me-1"></i> Actualizar
                        </button>
                    </div>

                    <!-- Tracking Fields (appear when shipping) -->
                    <div id="trackingFields" class="mt-3 p-3 rounded-3 border border-dashed" 
                         style="display:<?= $show_tracking ? 'block' : 'none' ?>; background:#f8f9fa; border-style:dashed!important;">
                        <p class="small fw-bold text-muted mb-3"><i class="bi bi-info-circle me-1"></i>Registra la trazabilidad de envío (Recomendado)</p>
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-muted">Empresa Courier</label>
                                <input type="text" name="envio_courier" class="form-control shadow-none"
                                       placeholder="Ej: Olva Courier, Shalom..."
                                       value="<?= htmlspecialchars($pedido->envio_courier ?? '') ?>">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-bold text-muted">Número de Seguimiento (Guía)</label>
                                <input type="text" name="envio_tracking" class="form-control shadow-none"
                                       placeholder="Ej: OC-28374918-2026"
                                       value="<?= htmlspecialchars($pedido->envio_tracking ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>

        <!-- 2. Productos del Pedido -->
        <div class="admin-card card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-0 fw-bold py-3 px-4 bg-white border-bottom">
                <i class="bi bi-cart3 me-2 text-primary"></i> Productos del Pedido
            </div>
            <div class="card-body p-0">
                <?php while($prod = $productos->fetch_object()): ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <img src="<?= Utils::showImage($prod->imagen) ?>" alt="img"
                         style="width:60px;height:60px;object-fit:cover;border-radius:10px;border:1px solid #eee;">
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($prod->nombre) ?></div>
                        <?php if(!empty($prod->talla)): ?>
                            <small class="badge bg-light text-dark border"><?= htmlspecialchars($prod->talla) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary">S/ <?= number_format($prod->precio_unitario ?? $prod->precio, 2) ?></div>
                        <small class="text-muted">x<?= $prod->unidades ?></small>
                    </div>
                </div>
                <?php endwhile; ?>

                <div class="p-3 text-end bg-light">
                    <small class="text-muted d-block mb-1">Costo envío: S/ <?= number_format($pedido->coste_envio ?? 0, 2) ?></small>
                    <span class="fw-bolder fs-5 text-primary">Total: S/ <?= number_format($pedido->total, 2) ?></span>
                </div>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN: Order Info + Destination -->
    <div class="col-lg-5 d-flex flex-column gap-4">

        <!-- 3. Destinatario -->
        <div class="admin-card card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 fw-bold py-3 px-4 bg-white border-bottom">
                <i class="bi bi-geo-alt-fill me-2 text-danger"></i> Destinatario
            </div>
            <div class="card-body px-4 py-3 d-flex flex-column gap-2">
                <div class="d-flex gap-2 align-items-start">
                    <i class="bi bi-person-fill text-muted mt-1"></i>
                    <div>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($nombre_dest) ?></div>
                        <small class="text-muted">Nombre del destinatario</small>
                    </div>
                </div>
                <?php if(!empty($telefono_dest) && $telefono_dest !== '—'): ?>
                <div class="d-flex gap-2 align-items-start">
                    <i class="bi bi-telephone-fill text-muted mt-1"></i>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($telefono_dest) ?></div>
                        <small class="text-muted">Teléfono de contacto</small>
                    </div>
                </div>
                <?php endif; ?>
                <div class="d-flex gap-2 align-items-start">
                    <i class="bi bi-house-fill text-muted mt-1"></i>
                    <div>
                        <div class="text-dark"><?= htmlspecialchars($address_dest) ?></div>
                        <small class="text-muted">Dirección de entrega</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Tracking Asignado (si tiene) -->
        <?php if(!empty($pedido->envio_courier) || !empty($pedido->envio_tracking)): ?>
        <div class="admin-card card border-0 shadow-sm rounded-4" style="border-left:4px solid #0d6efd!important;">
            <div class="card-header border-0 fw-bold py-3 px-4 bg-white border-bottom">
                <i class="bi bi-truck me-2 text-primary"></i> Información de Envío
            </div>
            <div class="card-body px-4 py-3 d-flex flex-column gap-2">
                <?php if(!empty($pedido->envio_courier)): ?>
                <div>
                    <small class="text-muted fw-bold d-block">Empresa Courier</small>
                    <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($pedido->envio_courier) ?></span>
                </div>
                <?php endif; ?>
                <?php if(!empty($pedido->envio_tracking)): ?>
                <div>
                    <small class="text-muted fw-bold d-block">Número de Seguimiento</small>
                    <div class="d-flex align-items-center gap-2">
                        <code class="fs-6 text-primary fw-bold"><?= htmlspecialchars($pedido->envio_tracking) ?></code>
                        <button class="btn btn-sm btn-outline-secondary rounded-pill" 
                                onclick="navigator.clipboard.writeText('<?= htmlspecialchars($pedido->envio_tracking) ?>'); this.innerHTML='<i class=\'bi bi-check2\'></i> Copiado'; setTimeout(()=> this.innerHTML='<i class=\'bi bi-clipboard\'></i> Copiar', 2000)">
                            <i class="bi bi-clipboard"></i> Copiar
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- 5. Información del Pedido -->
        <div class="admin-card card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 fw-bold py-3 px-4 bg-white border-bottom">
                <i class="bi bi-info-circle me-2 text-secondary"></i> Datos del Pedido
            </div>
            <div class="card-body px-4 py-3">
                <table class="table table-sm table-borderless mb-0" style="font-size:.9rem;">
                    <tbody>
                        <tr>
                            <td class="text-muted fw-medium ps-0">Nº Pedido</td>
                            <td class="fw-bold text-end">#<?= str_pad($pedido->id, 4, '0', STR_PAD_LEFT) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-medium ps-0">Fecha</td>
                            <td class="fw-bold text-end"><?= date('d M Y, H:i', strtotime($pedido->created_at ?? 'now')) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-medium ps-0">Método de Pago</td>
                            <td class="fw-bold text-end" style="font-size:.8rem;"><?= strtoupper($pedido->metodo_pago ?? 'N/A') ?></td>
                        </tr>
                        <?php if($pedido->payment_id): ?>
                        <tr>
                            <td class="text-muted fw-medium ps-0">ID Transacción MP</td>
                            <td class="fw-bold text-end" style="font-size:.78rem;"><?= $pedido->payment_id ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="border-top">
                            <td class="text-muted fw-medium ps-0">Subtotal</td>
                            <td class="fw-bold text-end">S/ <?= number_format($pedido->total - ($pedido->coste_envio ?? 0), 2) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-medium ps-0">Costo Envío</td>
                            <td class="fw-bold text-end">S/ <?= number_format($pedido->coste_envio ?? 0, 2) ?></td>
                        </tr>
                        <tr class="border-top">
                            <td class="fw-bolder ps-0 text-dark fs-6">TOTAL</td>
                            <td class="fw-bolder text-end fs-5 text-primary">S/ <?= number_format($pedido->total, 2) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<script>
function toggleTrackingFields(estado) {
    const show = ['sended','outfordelivery','delivered'].includes(estado);
    document.getElementById('trackingFields').style.display = show ? 'block' : 'none';
}
</script>
