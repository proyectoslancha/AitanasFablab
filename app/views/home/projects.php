<?php
    $__cfg = new StoreConfig();
    $__c   = $__cfg->getAll();
    $empresa_data = $__c;

    $page_title = "Proyectos - ". ($empresa_data->nombre_empresa ?? $empresa_data->nombre ?? 'Aitanas Fablab');
    require_once '../app/views/store/layout/header.php'; 
?>

<!-- Corporate Hero Section -->
<section class="hero-corporate py-5 mb-5">
    <div class="container text-center text-md-start">
        <h1 class="display-4 fw-bold mb-3">Casos de Éxito</h1>
        <p class="lead text-muted-custom" style="color: #cbd5e1; max-width: 600px;">
            Soluciones industriales reales desarrolladas en nuestro centro de innovación, combinando ingeniería paramétrica y manufactura avanzada.
        </p>
    </div>
</section>

<div class="container mb-5 pb-5">
    
    <!-- CTA rápido -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5 pb-4 border-bottom">
        <p class="text-muted mb-0">Conoce los proyectos que hemos desarrollado para empresas líderes del sector industrial.</p>
        <a href="<?= base_url ?>storecontact/index" class="btn btn-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-chat-dots me-2"></i>Comenta tu Proyecto
        </a>
    </div>

    <!-- Grid de Proyectos -->
    <div class="row g-4">
        
        <?php if(empty($proyectos)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-briefcase fs-1 text-muted mb-3 d-block opacity-50"></i>
                <h4 class="fw-bold text-dark">Próximamente</h4>
                <p class="text-muted">Estamos documentando nuestros mejores casos de éxito para compartirlos contigo.</p>
            </div>
        <?php else: ?>
            <?php foreach($proyectos as $proy): ?>
                <div class="col-md-6 mb-4">
                    <?php $proy_link = !empty($proy['slug']) ? base_url . 'webproyecto/leer/' . $proy['slug'] : base_url . 'storecontact/index'; ?>
                    <a href="<?= $proy_link ?>" class="card h-100 border-0 shadow-sm text-decoration-none transition-all hover-shadow-lg">
                        <figure class="ratio ratio-16x9 m-0 bg-light-gray border-bottom overflow-hidden">
                            <?php if(strpos($proy['imagen_principal'], 'http') === 0): ?>
                                <img src="<?= htmlspecialchars($proy['imagen_principal']) ?>" class="object-fit-cover transition-all hover-scale" alt="<?= htmlspecialchars($proy['titulo']) ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/img/logo/logo.png';">
                            <?php else: ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($proy['imagen_principal']) ?>" class="object-fit-cover transition-all hover-scale" alt="<?= htmlspecialchars($proy['titulo']) ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/img/logo/logo.png';">
                            <?php endif; ?>
                        </figure>
                        <div class="card-body p-4 d-flex flex-column">
                            <?php if($proy['cliente']): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 align-self-start mb-3"><?= htmlspecialchars(strtoupper($proy['cliente'])) ?></span>
                            <?php endif; ?>
                            <h4 class="card-title fw-bold mb-3 text-dark"><?= htmlspecialchars($proy['titulo']) ?></h4>
                            <p class="card-text text-muted mb-0 mt-auto"><?= htmlspecialchars($proy['descripcion_corta']) ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
    
    <style>
    .hover-scale { transition: transform 0.4s ease; }
    .card:hover .hover-scale { transform: scale(1.05); }
    </style>
</div>

<?php require_once '../app/views/store/layout/footer.php'; ?>
