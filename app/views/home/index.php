<?php
    $__cfg = new StoreConfig();
    $__c   = $__cfg->getAll();
    $empresa_data = $__c;

    $page_title = "Inicio - ". ($empresa_data->nombre_empresa ?? $empresa_data->nombre ?? 'Aitanas Fablab');
    require_once '../app/views/store/layout/header.php'; 
?>
<?php if(!empty($slides) && ($cms['slider_visible'] ?? 'SI') === 'SI'): ?>
<!-- ============================================================
     SLIDER PRINCIPAL (Solo cuando hay slides activos en la DB)
     ============================================================ -->
<section class="position-relative overflow-hidden" style="background:#0A0F1C;">
    <div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        
        <!-- Indicators -->
        <div class="carousel-indicators">
            <?php foreach($slides as $i => $sl): ?>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="<?= $i ?>" 
                        class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i+1 ?>"></button>
            <?php endforeach; ?>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <?php foreach($slides as $i => $sl):
                $sl_img = strpos($sl['imagen_url'], 'http') === 0 ? $sl['imagen_url'] : base_url . $sl['imagen_url'];
                $sl_link = !empty($sl['enlace']) ? (strpos($sl['enlace'], 'http') === 0 ? $sl['enlace'] : base_url . ltrim($sl['enlace'], '/')) : null;
            ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <!-- Background Image with overlay -->
                <div class="position-relative" style="height: 580px; min-height: 50vh;">
                    <img src="<?= htmlspecialchars($sl_img) ?>" 
                         class="d-block w-100 h-100 object-fit-cover" 
                         alt="<?= htmlspecialchars($sl['titulo']) ?>"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920&q=80';">
                    <!-- Gradient Overlay -->
                    <div class="position-absolute top-0 start-0 w-100 h-100" 
                         style="background: linear-gradient(to right, rgba(10,15,28,0.88) 40%, rgba(10,15,28,0.3) 100%);"></div>
                    
                    <!-- Slide Content -->
                    <div class="position-absolute top-50 start-0 translate-middle-y w-100 px-4 px-xl-5" style="max-width:700px;">
                        <div class="ps-0 ps-lg-3">
                            <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-primary px-3 py-2 rounded-pill mb-4 d-inline-block fw-semibold" style="letter-spacing:.05em;">
                                <i class="bi bi-lightning-charge-fill me-1"></i> Aitanas FabLab
                            </span>
                            <h2 class="display-4 fw-bolder text-white mb-3 lh-sm" style="text-shadow:0 2px 20px rgba(0,0,0,.5);">
                                <?= htmlspecialchars($sl['titulo']) ?>
                            </h2>
                            <?php if(!empty($sl['descripcion'])): ?>
                            <p class="lead mb-4 fw-light" style="color:#CBD5E1; max-width:560px; text-shadow:0 1px 6px rgba(0,0,0,.4);">
                                <?= htmlspecialchars($sl['descripcion']) ?>
                            </p>
                            <?php endif; ?>
                            <?php if($sl_link): ?>
                            <a href="<?= htmlspecialchars($sl_link) ?>" 
                               class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg" style="letter-spacing:.03em;">
                                <?= htmlspecialchars($sl['texto_boton'] ?? 'Saber más') ?> <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev" style="width:60px;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next" style="width:60px;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</section>
<?php endif; ?>

<?php if (($cms['hero_visible'] ?? 'SI') === 'SI'): ?>
<!-- Corporate Hero Section -->
<section class="hero-corporate">
    <div class="container-fluid px-4 px-xl-5 relative z-10">
        <div class="row align-items-center min-vh-75 py-5">
            <div class="col-lg-7 mb-5 mb-lg-0 pe-lg-5">
                <span class="badge bg-primary text-white mb-4 fs-6 px-3 py-2 rounded-pill shadow-sm bg-opacity-25 border-primary"><?= htmlspecialchars($cms['hero_badge'] ?? 'TECNOLOGÍA & INNOVACIÓN B2B') ?></span>
                <h1 class="display-3 fw-bold mb-4 tracking-tight">
                    <?= htmlspecialchars($cms['hero_title_1'] ?? 'Centro de Excelencia en') ?> <span class="text-primary"><?= htmlspecialchars($cms['hero_title_2'] ?? 'Fabricación Digital') ?></span>
                </h1>
                <p class="lead mb-5 fw-light" style="color: #94A3B8; max-width: 650px;">
                    <?= htmlspecialchars($cms['hero_desc'] ?? 'Aceleramos la innovación de tu empresa mediante acceso a impresión 3D industrial.') ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?=base_url?>storeproduct/index" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold fs-6"><?= htmlspecialchars($cms['hero_btn_1'] ?? 'COMIENZA A FABRICAR') ?> <i class="bi bi-arrow-right ms-2"></i></a>
                    <a href="<?=base_url?>storecontact/index" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold fs-6"><?= htmlspecialchars($cms['hero_btn_2'] ?? 'SOLICITAR COTIZACIÓN') ?></a>
                </div>
            </div>
            <div class="col-lg-5 position-relative">
                <div class="position-absolute w-100 h-100 bg-primary rounded-circle opacity-25" style="top: -20%; right: -20%; filter: blur(80px);"></div>
                <?php $hero_img_src = !empty($cms['hero_image']) ? $cms['hero_image'] : 'https://images.unsplash.com/photo-1565688534245-05d6b5be184a?w=900&q=80'; ?>
                <img src="<?= htmlspecialchars($hero_img_src) ?>" alt="Fabricación Digital Aitanas Fablab" class="img-fluid rounded-4 shadow-lg position-relative border border-secondary border-opacity-25 p-2 bg-dark" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800&q=80';">
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (($cms['stats_visible'] ?? 'SI') === 'SI'): ?>
<!-- Stats / Trust Section -->
<section class="position-relative z-20" style="margin-top: -50px;">
    <div class="container-fluid px-4 px-xl-5">
        <div class="bg-white rounded-4 shadow-lg p-4 p-md-5 border border-light">
            <div class="row text-center align-items-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0 border-end border-light">
                    <h2 class="display-5 fw-bolder text-dark mb-1"><?= htmlspecialchars($cms['stat_1_num'] ?? '50+') ?></h2>
                    <p class="text-muted fw-bold text-uppercase small mb-0 tracking-wider"><?= htmlspecialchars($cms['stat_1_text'] ?? 'Máquinas CNC') ?></p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0 border-end border-light">
                    <h2 class="display-5 fw-bolder text-dark mb-1"><?= htmlspecialchars($cms['stat_2_num'] ?? '2K') ?></h2>
                    <p class="text-muted fw-bold text-uppercase small mb-0 tracking-wider"><?= htmlspecialchars($cms['stat_2_text'] ?? 'Ingenieros Activos') ?></p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0 border-end border-light">
                    <h2 class="display-5 fw-bolder text-dark mb-1"><?= htmlspecialchars($cms['stat_3_num'] ?? '150+') ?></h2>
                    <p class="text-muted fw-bold text-uppercase small mb-0 tracking-wider"><?= htmlspecialchars($cms['stat_3_text'] ?? 'Proyectos B2B') ?></p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <h2 class="display-5 fw-bolder text-primary mb-1"><?= htmlspecialchars($cms['stat_4_num'] ?? '99%') ?></h2>
                    <p class="text-muted fw-bold text-uppercase small mb-0 tracking-wider"><?= htmlspecialchars($cms['stat_4_text'] ?? 'Precisión Dimensional') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (($cms['servicios_visible'] ?? 'SI') === 'SI'): ?>
<!-- Core Services -->
<section class="section-padding pb-5">
    <div class="container-fluid px-4 px-xl-5">
        <div class="row mb-5 justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold text-uppercase small mb-3 d-inline-block"><?= htmlspecialchars($cms['srv_badge'] ?? 'Soluciones Integrales') ?></span>
                <h2 class="display-5 fw-bold mb-4 text-dark tracking-tight"><?= htmlspecialchars($cms['srv_title_1'] ?? 'Capacidades') ?> <span class="text-primary"><?= htmlspecialchars($cms['srv_title_2'] ?? 'Industriales') ?></span></h2>
                <p class="text-muted lead pb-2 mx-auto" style="max-width: 700px;"><?= htmlspecialchars($cms['srv_desc'] ?? 'Ofrecemos un stack tecnológico completo para cubrir el ciclo de vida de tu producto.') ?></p>
            </div>
        </div>
        
        <div class="row g-4 pt-3">
            <?php if (!empty($servicios)): ?>
                <?php foreach ($servicios as $index => $srv): ?>
                <div class="col-md-4">
                    <div class="card h-100 p-4 shadow-sm transition-all hover-shadow-lg rounded-4 text-center pb-5 <?= ($index % 2 != 0) ? 'border-primary border-bottom border-3 border-opacity-75' : 'border-light' ?>">
                        <div class="card-body p-2">
                            <div class="<?= ($index % 2 != 0) ? 'bg-primary text-white' : 'bg-dark text-white' ?> d-inline-flex align-items-center justify-content-center rounded-circle mb-4 shadow" style="width: 80px; height: 80px;">
                                <i class="bi <?= htmlspecialchars($srv['icono'] ?? 'bi-box-seam') ?> fs-1"></i>
                            </div>
                            <h4 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($srv['titulo']) ?></h4>
                            <p class="card-text text-muted mb-4"><?= htmlspecialchars($srv['descripcion_corta']) ?></p>
                            <?php if (!empty($srv['enlace'])): 
                                $link = $srv['enlace'];
                                if (strpos($link, 'http') !== 0) {
                                    $link = base_url . ltrim($link, '/');
                                }
                            ?>
                                <a href="<?= htmlspecialchars($link) ?>" class="btn btn-link text-primary fw-bold text-decoration-none p-0">Ver Capacidades <i class="bi bi-arrow-right"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    Nuestras capacidades industriales están siendo actualizadas.
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5 pt-4">
            <a href="<?=base_url?>storeproduct/index" class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold tracking-wide"><?= htmlspecialchars($cms['srv_btn_all'] ?? 'VER TODOS LOS SERVICIOS') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (($cms['destacados_visible'] ?? 'SI') === 'SI'): ?>
<!-- Unified Store Front: Top Products -->
<section class="section-padding bg-main" style="background-color: var(--bg-main);">
    <div class="container-fluid px-4 px-xl-5">
        <div class="row align-items-end mb-5">
            <div class="col-md-8 mb-4 mb-md-0">
                <h2 class="display-6 fw-bold mb-3 text-dark tracking-tight"><?= htmlspecialchars($cms['cat_title_1'] ?? 'Servicios On-Demand') ?> <span class="text-primary"><?= htmlspecialchars($cms['cat_title_2'] ?? 'Destacados') ?></span></h2>
                <p class="text-muted lead pb-2 m-0 border-start border-primary border-4 ps-3"><?= htmlspecialchars($cms['cat_desc'] ?? 'Acelera tu producción configurando servicios industriales al instante.') ?></p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?=base_url?>storeproduct/index" class="btn btn-primary rounded-pill px-4 py-2 fw-bold"><?= htmlspecialchars($cms['cat_btn'] ?? 'Ir al Catálogo') ?> <i class="bi bi-grid-3x3-gap-fill ms-2"></i></a>
            </div>
        </div>
        
        <div class="row g-4">
        <?php 
        $productoModel = new StoreProduct();
        $destacados = $productoModel->getDestacados(4);
        
        if($destacados && $destacados->num_rows > 0):
            while($pro = $destacados->fetch_object()):
        ?>
            <div class="col-sm-6 col-lg-3">
                <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="card h-100 text-decoration-none border-0 shadow-sm rounded-4 overflow-hidden product-card-hover group">
                    <div class="position-relative bg-white pt-4 px-4 pb-2" style="height: 220px;">
                        <?php if($pro->stock <= 0): ?>
                            <div class="position-absolute top-0 end-0 m-3 z-10">
                                <span class="badge badge-error rounded-pill px-3 py-2 shadow-sm bg-danger text-white">Agotado</span>
                            </div>
                        <?php endif; ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                            <img src="<?=Utils::showImage($pro->imagen)?>" class="img-fluid transition-all duration-300 transform group-hover-scale" style="max-height: 160px; object-fit: contain;" alt="<?=$pro->nombre?>">
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column bg-white border-top border-light">
                        <h5 class="card-title fs-6 fw-bold mb-2 text-dark lh-sm"><?=$pro->nombre?></h5>
                        <p class="text-muted small mb-4" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($pro->descripcion_corta ?: 'Servicio profesional a tu medida.') ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bolder text-primary fs-4"><?=Utils::formatPrice($pro->precio)?></span>
                            <?php if($pro->stock > 0): ?>
                                <span class="btn btn-sm btn-dark rounded-circle shadow-sm" style="width: 36px; height: 36px; display:flex; align-items:center; justify-content:center;"><i class="bi bi-plus-lg fs-5"></i></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <div class="col-12 text-center py-5 bg-white rounded-4 border border-light shadow-sm">
                <i class="bi bi-inboxes fs-1 text-muted mb-3 d-block"></i>
                <p class="text-muted fw-medium lead mb-0">Catálogo en actualización. Vuelve pronto.</p>
            </div>
        <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if(!empty($galeria)): ?>
<!-- Home Gallery Section -->
<section class="section-padding bg-white">
    <div class="container-fluid px-4 px-xl-5">
        <div class="row mb-5 justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold text-uppercase small mb-3 d-inline-block">Nuestras Instalaciones</span>
                <h2 class="display-6 fw-bold mb-4 text-dark tracking-tight">Galería de <span class="text-primary">Procesos</span></h2>
                <p class="text-muted lead pb-2 mx-auto" style="max-width: 700px;">Un vistazo al interior de nuestro laboratorio y nuestras capacidades de manufactura en acción.</p>
            </div>
        </div>
        
        <div class="row g-3">
            <?php foreach($galeria as $img): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 group transition-all hover-shadow-lg">
                        <img src="<?= htmlspecialchars($img['imagen_url']) ?>" class="w-100 h-100 object-fit-cover transition-all duration-300 transform group-hover-scale" alt="<?= htmlspecialchars($img['titulo']) ?>" style="min-height: 250px;">
                        <?php if($img['titulo']): ?>
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-75 text-white text-truncate small fw-medium transition-all transform translate-y-full group-hover-translate-y-0" style="opacity: 0;">
                            <?= htmlspecialchars($img['titulo']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<style>
.group-hover-scale { transition: transform 0.4s ease; }
.group:hover .group-hover-scale { transform: scale(1.05); }
.group-hover-translate-y-0 { transform: translateY(100%); transition: all 0.3s ease; }
.group:hover .group-hover-translate-y-0 { transform: translateY(0); opacity: 1 !important; }
</style>
<?php endif; ?>

<?php if (($cms['cta_visible'] ?? 'SI') === 'SI'): ?>
<!-- CTA Section -->
<section class="section-padding text-center bg-dark text-white position-relative overflow-hidden hero-corporate border-0" style="padding: 6rem 0;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(37,99,235,0.2) 0%, transparent 100%);"></div>
    <div class="container-fluid px-4 px-xl-5 position-relative z-10">
        <div class="row justify-content-center">
            <div class="col-lg-8 py-4">
                <span class="badge bg-white text-dark mb-4 fs-6 px-3 py-2 rounded-pill tracking-wide shadow-lg"><?= htmlspecialchars($cms['cta_badge'] ?? '¿LISTO PARA ESCALAR?') ?></span>
                <h2 class="display-4 fw-bold mb-4 text-white tracking-tight"><?= htmlspecialchars($cms['cta_title'] ?? 'Inicia tu próximo proyecto hoy.') ?></h2>
                <p class="lead mb-5 opacity-75 fw-light mx-auto" style="max-width: 600px;"><?= htmlspecialchars($cms['cta_desc'] ?? 'Nuestros ingenieros están listos para revisar tu modelo CAD y asesorarte en el mejor proceso manufacturero.') ?></p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="<?=base_url?>storecontact/index" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg"><?= htmlspecialchars($cms['cta_btn_1'] ?? 'Contactar Soporte Técnico') ?></a>
                    <a href="<?=base_url?>storeuser/registro" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold"><?= htmlspecialchars($cms['cta_btn_2'] ?? 'Crear Cuenta B2B') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once '../app/views/store/layout/footer.php'; ?>