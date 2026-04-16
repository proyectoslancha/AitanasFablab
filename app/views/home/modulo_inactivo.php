<?php
// app/views/home/modulo_inactivo.php
require_once VIEWS_PATH . 'layout/header.php';
?>
<main class="main-content d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="text-center p-5 bg-white border rounded-4 shadow-sm" style="max-width: 500px;">
        <div class="mb-4 text-secondary">
            <i class="bi bi-shield-lock-fill" style="font-size: 5rem; color: var(--core-secondary);"></i>
        </div>
        <h2 class="fw-bold tracking-tight mb-3" style="color: var(--core-primary);">Módulo Inactivo</h2>
        <p class="text-muted mb-4 fs-5">
            El sistema que intentas visitar ha sido deshabilitado temporalmente por administración.
        </p>
        <a href="<?=base_url?>" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm transition-all hover-transform-y">
            <i class="bi bi-house-door-fill me-2"></i> Volver al Inicio
        </a>
    </div>
</main>
<?php require_once VIEWS_PATH . 'layout/footer.php'; ?>
