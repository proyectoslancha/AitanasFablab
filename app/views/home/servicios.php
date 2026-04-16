<?php
// app/views/home/servicios.php
/** @var string $wa_num */
/** @var array $servicios */
$page_title = "Servicios - Aitanas Fab Lab";
require_once '../app/views/store/layout/header.php';
?>

<!-- ════════════════════════════════════════
     HERO DE SERVICIOS
════════════════════════════════════════ -->
<section class="py-4 bg-dark position-relative overflow-hidden" style="min-height:220px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg,#0f172a 60%,#1e293b); z-index:0;"></div>
    <div class="position-absolute" style="top:-60px;right:-60px;width:400px;height:400px;background:radial-gradient(circle,rgba(var(--bs-primary-rgb),.18) 0%,transparent 70%);z-index:0;"></div>
    <div class="container-fluid px-4 px-xl-5 position-relative" style="z-index:1;">
        <div class="row align-items-center py-3">
            <div class="col-lg-8">
                <span class="badge text-primary border border-primary border-opacity-50 rounded-pill px-3 py-2 mb-3 bg-primary bg-opacity-10 fw-medium">
                    <i class="bi bi-tools me-1"></i> SERVICIOS DE FABRICACIÓN DIGITAL
                </span>
                <h1 class="display-4 fw-bold text-white mb-4" style="letter-spacing:-0.02em;">
                    Hacemos realidad <span class="text-primary">tu idea</span>
                </h1>
                <p class="lead mb-0" style="color:#94A3B8;max-width:600px;">
                    Desde impresión 3D en arcilla hasta maquetas arquitectónicas — diseñamos, fabricamos y entregamos. 
                    Solicita directamente por la web o por WhatsApp.
                </p>
            </div>
            <div class="col-lg-4 text-end d-none d-lg-block">
                <div class="d-flex gap-3 justify-content-end">
                    <div class="text-center text-white">
                        <div class="display-5 fw-bold text-primary"><?= count($servicios) ?>+</div>
                        <div class="small text-secondary">Servicios disponibles</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     GRID DE SERVICIOS
════════════════════════════════════════ -->
<section class="py-5 bg-light">
    <div class="container-fluid px-4 px-xl-5">

        <?php if (empty($servicios)): ?>
        <div class="text-center py-5">
            <i class="bi bi-tools display-1 text-muted d-block mb-3 opacity-25"></i>
            <h4 class="text-muted">Servicios próximamente</h4>
            <p class="text-muted">Estamos configurando nuestros servicios. Contáctanos directamente.</p>
            <a href="<?= base_url ?>storecontact/index" class="btn btn-primary rounded-pill px-5">Contactar</a>
        </div>
        <?php else: ?>

        <div class="row g-4">
        <?php foreach ($servicios as $srv): 
            $wa_text = urlencode(($srv['whatsapp_msg'] ?? '') ?: 'Hola! Quiero cotizar el servicio: ' . $srv['titulo']);
            $wa_link = "https://wa.me/{$wa_num}?text={$wa_text}";
            $precio  = !empty($srv['precio_desde'] ?? null) ? 'Desde S/ ' . number_format($srv['precio_desde'], 0) : 'Cotizar';
            $tiene_img = !empty($srv['imagen'] ?? null);
            $img_src = $tiene_img 
                ? (strpos($srv['imagen'],'http') === 0 ? $srv['imagen'] : base_url . 'assets/img/servicios/' . $srv['imagen']) 
                : null;
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden service-card" 
                     style="transition:transform .2s,box-shadow .2s;">
                    
                    <!-- Imagen o placeholder visual -->
                    <div class="service-card-img position-relative" style="height:220px;overflow:hidden;background:<?= $tiene_img ? '#0f172a' : 'linear-gradient(135deg,#1e293b,#0f172a)' ?>;">
                        <?php if ($img_src): ?>
                            <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($srv['titulo']) ?>"
                                 class="w-100 h-100" style="object-fit:cover;opacity:.85;transition:transform .4s;">
                        <?php else: ?>
                            <!-- Placeholder visual con ícono grande -->
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="bi <?= htmlspecialchars($srv['icono'] ?? 'bi-tools') ?> text-primary" 
                                   style="font-size:5rem;opacity:.3;"></i>
                            </div>
                        <?php endif; ?>
                        <!-- Badge de precio -->
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark text-primary border border-primary border-opacity-50 px-3 py-2 rounded-pill fw-bold">
                                <?= htmlspecialchars($precio) ?>
                            </span>
                        </div>
                        <!-- Ícono en overlay -->
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle shadow" 
                                 style="width:44px;height:44px;">
                                <i class="bi <?= htmlspecialchars($srv['icono'] ?? 'bi-tools') ?> text-white fs-5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="card-body p-4 d-flex flex-column bg-white">
                        <h4 class="fw-bold text-dark mb-2 lh-sm"><?= htmlspecialchars($srv['titulo']) ?></h4>
                        <p class="text-muted small mb-3 flex-grow-1">
                            <?= htmlspecialchars($srv['descripcion_corta']) ?>
                        </p>
                        
                        <?php if (!empty($srv['descripcion_larga'] ?? null)): ?>
                        <p class="small text-secondary mb-3 border-start border-primary border-2 ps-3" 
                           style="font-size:.83rem;line-height:1.5;">
                            <?= htmlspecialchars($srv['descripcion_larga']) ?>
                        </p>
                        <?php endif; ?>

                        <!-- Botones de contacto -->
                        <div class="d-flex gap-2 mt-auto pt-2 border-top border-light">
                            
                            <!-- Botón WhatsApp -->
                            <a href="<?= $wa_link ?>" target="_blank" rel="noopener"
                               class="btn btn-success flex-grow-1 rounded-pill fw-bold shadow-sm py-2"
                               title="Contactar por WhatsApp">
                                <i class="bi bi-whatsapp me-2"></i>WhatsApp
                            </a>

                            <!-- Botón Solicitar por Web -->
                            <?php if (isset($_SESSION['identity'])): ?>
                                <a href="<?= base_url ?>storemensaje/solicitar?servicio=<?= $srv['id'] ?>"
                                   class="btn btn-primary flex-grow-1 rounded-pill fw-bold shadow-sm py-2">
                                    <i class="bi bi-send me-2"></i>Solicitar
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url ?>storeuser/login?redirect=storemensaje/solicitar?servicio=<?= $srv['id'] ?>"
                                   class="btn btn-outline-primary flex-grow-1 rounded-pill fw-bold py-2"
                                   title="Inicia sesión para solicitar">
                                    <i class="bi bi-lock me-1"></i> Solicitar
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

        <?php endif; ?>

        <!-- CTA de contacto -->
        <div class="row justify-content-center mt-5 pt-3">
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-center" 
                     style="background:linear-gradient(135deg,#0f172a,#1e293b);">
                    <i class="bi bi-chat-dots-fill text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold text-white mb-2">¿No encuentras lo que necesitas?</h3>
                    <p class="text-secondary mb-4">Cuéntanos tu proyecto y te diseñamos una solución a medida.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="https://wa.me/<?= $wa_num ?>" target="_blank"
                           class="btn btn-success rounded-pill px-5 fw-bold shadow">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp directo
                        </a>
                        <a href="<?= base_url ?>storecontact/index"
                           class="btn btn-outline-light rounded-pill px-5 fw-bold">
                            <i class="bi bi-envelope me-2"></i> Formulario de contacto
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 60px rgba(0,0,0,.12) !important;
}
.service-card:hover .service-card-img img {
    transform: scale(1.06);
}
</style>

<?php require_once '../app/views/store/layout/footer.php'; ?>
