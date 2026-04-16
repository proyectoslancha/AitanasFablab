<?php
    $__cfg = new StoreConfig();
    $__c   = $__cfg->getAll();
    $empresa_data = $__c;

    $page_title = "Blog & Noticias - ". ($empresa_data->nombre_empresa ?? $empresa_data->nombre ?? 'Aitanas Fablab');
    require_once '../app/views/store/layout/header.php'; 
?>

<!-- Corporate Hero Section -->
<section class="hero-corporate py-5 mb-5">
    <div class="container text-center text-md-start">
        <h1 class="display-4 fw-bold mb-3">Noticias y Recursos</h1>
        <p class="lead text-muted-custom" style="color: #cbd5e1; max-width: 600px;">
            Investigaciones, guías técnicas y novedades de la comunidad y la manufactura avanzada.
        </p>
    </div>
</section>

<div class="container mb-5 pb-5">
    
    <div class="row">
        <!-- Sidebar / Categorías -->
        <div class="col-lg-3 mb-5 pr-lg-5">
            <h5 class="fw-bold text-uppercase mb-4 text-primary border-bottom pb-2">Explorar</h5>
            <div class="list-group list-group-flush mb-5">
                <a href="<?= base_url ?>home/blog" class="list-group-item list-group-item-action border-0 px-0 fw-medium d-flex align-items-center text-secondary"><i class="bi bi-chevron-right fs-6 me-2"></i> Todos los artículos</a>
                <a href="<?= base_url ?>home/projects" class="list-group-item list-group-item-action border-0 px-0 fw-medium d-flex align-items-center text-muted"><i class="bi bi-chevron-right fs-6 me-2"></i> Casos de Éxito</a>
                <a href="<?= base_url ?>storecontact/index" class="list-group-item list-group-item-action border-0 px-0 fw-medium d-flex align-items-center text-muted"><i class="bi bi-chevron-right fs-6 me-2"></i> Contacto</a>
                <a href="<?= base_url ?>storeproduct/index" class="list-group-item list-group-item-action border-0 px-0 fw-medium d-flex align-items-center text-muted"><i class="bi bi-chevron-right fs-6 me-2"></i> Ver Catálogo</a>
            </div>
            
            <div class="p-4 text-center bg-light-gray rounded shadow-sm mt-2">
                <div class="bg-primary bg-opacity-10 d-inline-flex p-3 rounded-circle text-primary mb-3">
                    <i class="bi bi-chat-dots fs-3"></i>
                </div>
                <h5 class="fw-bold fs-5 mb-2">¿Tienes un proyecto?</h5>
                <p class="text-muted mb-4 small">Cuéntanos tu reto de ingeniería y te asesoramos sin compromiso.</p>
                <a href="<?= base_url ?>storecontact/index" class="btn btn-primary w-100 rounded-pill fw-bold">Contactar Ahora</a>
            </div>
        </div>

        <!-- Main Blog List -->
        <div class="col-lg-9">
            
            <?php if(empty($articulos)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-journal-x fs-1 text-muted d-block opacity-50 mb-3"></i>
                    <h4 class="fw-bold text-dark">Sin publicaciones</h4>
                    <p class="text-muted">Pronto compartiremos nuevos recursos y artículos técnicos.</p>
                </div>
            <?php else: ?>
                <!-- Articulo Destacado -->
                <?php $featured = array_shift($articulos); ?>
                <?php 
                $feat_link = !empty($featured['slug']) ? base_url . 'webarticulo/leer/' . $featured['slug'] : base_url . 'home/blog';
                ?>
                <a href="<?= $feat_link ?>" class="card mb-5 flex-column flex-md-row border-0 shadow-sm text-decoration-none hover-shadow-lg transition-all overflow-hidden group">
                    <figure class="m-0 col-md-5 d-flex bg-light align-items-center justify-content-center overflow-hidden" style="min-height: 250px;">
                        <?php if($featured['imagen_portada']): ?>
                            <?php if(strpos($featured['imagen_portada'], 'http') === 0): ?>
                                <img src="<?= htmlspecialchars($featured['imagen_portada']) ?>" class="w-100 h-100 object-fit-cover transition-all duration-300 transform group-hover-scale" alt="<?= htmlspecialchars($featured['titulo']) ?>">
                            <?php else: ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($featured['imagen_portada']) ?>" class="w-100 h-100 object-fit-cover transition-all duration-300 transform group-hover-scale" alt="<?= htmlspecialchars($featured['titulo']) ?>">
                            <?php endif; ?>
                        <?php else: ?>
                            <i class="bi bi-journal-text display-3 text-muted opacity-25"></i>
                        <?php endif; ?>
                    </figure>
                    <div class="card-body p-4 p-lg-5 col-md-7 d-flex flex-column">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 align-self-start mb-3 px-3 py-1 rounded-pill">DESTACADO</span>
                        <h3 class="card-title fw-bold mb-3 text-dark"><?= htmlspecialchars($featured['titulo']) ?></h3>
                        <p class="card-text text-muted mb-4"><?= htmlspecialchars($featured['resumen']) ?></p>
                        <p class="fw-medium mt-auto fs-6 mb-0 text-muted small"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($featured['created_at'])) ?> &bull; <i class="bi bi-eye ms-2 me-1"></i> <?= $featured['visitas'] ?></p>
                    </div>
                </a>

                <!-- Grilla Artículos Restantes -->
                <div class="row g-4">
                    <?php foreach($articulos as $art): ?>
                    <div class="col-md-6 mb-4">
                        <?php $art_link = !empty($art['slug']) ? base_url . 'webarticulo/leer/' . $art['slug'] : base_url . 'home/blog'; ?>
                        <a href="<?= $art_link ?>" class="card h-100 border-0 shadow-sm text-decoration-none group hover-shadow-lg transition-all">
                            <figure class="ratio ratio-16x9 m-0 bg-light-gray d-flex align-items-center justify-content-center border-bottom overflow-hidden">
                                <?php if($art['imagen_portada']): ?>
                                    <?php if(strpos($art['imagen_portada'], 'http') === 0): ?>
                                        <img src="<?= htmlspecialchars($art['imagen_portada']) ?>" class="w-100 h-100 object-fit-cover transition-all duration-300 transform group-hover-scale" alt="<?= htmlspecialchars($art['titulo']) ?>">
                                    <?php else: ?>
                                        <img src="<?= BASE_URL ?>/<?= htmlspecialchars($art['imagen_portada']) ?>" class="w-100 h-100 object-fit-cover transition-all duration-300 transform group-hover-scale" alt="<?= htmlspecialchars($art['titulo']) ?>">
                                    <?php endif; ?>
                                <?php else: ?>
                                    <i class="bi bi-card-text display-4 text-muted opacity-25 position-absolute top-50 start-50 translate-middle"></i>
                                <?php endif; ?>
                            </figure>
                            <div class="card-body p-4 d-flex flex-column">
                                <h4 class="card-title fw-bold mb-3 text-dark fs-5"><?= htmlspecialchars($art['titulo']) ?></h4>
                                <p class="card-text text-muted mb-0 mt-auto small" style="display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;"><?= htmlspecialchars($art['resumen']) ?></p>
                                <hr class="text-light my-3">
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($art['created_at'])) ?></small>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <style>
            .group-hover-scale { transition: transform 0.5s ease; }
            .group:hover .group-hover-scale { transform: scale(1.08); }
            </style>

            <!-- Pagination only shows if there are enough articles -->
            <?php if(count($articulos ?? []) >= 6): ?>
            <nav class="mt-5 pt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">Anterior</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require_once '../app/views/store/layout/footer.php'; ?>
