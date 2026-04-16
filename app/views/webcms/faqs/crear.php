<?php $page_title = isset($faq) ? "Editar FAQ" : "Nueva FAQ"; require_once '../app/views/admin/layout/admin_header.php'; ?>

<div class="admin-page-header d-flex align-items-center gap-3">
    <a href="<?= BASE_URL ?>/webfaq/index" class="btn btn-light border rounded-pill text-dark shadow-sm" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
        <i class="bi bi-arrow-left fs-5"></i>
    </a>
    <div>
        <h2 class="mb-0"><?= isset($faq) ? 'Editar FAQ' : 'Nueva Pregunta Frecuente' ?></h2>
    </div>
</div>

<div class="admin-card card" style="max-width:760px;">
    <div class="card-body p-4 p-xl-5">
        <form action="<?= BASE_URL ?>/webfaq/guardar" method="POST">
    <?= Utils::csrfField(); ?>
            <?php if(isset($faq)): ?>
            <input type="hidden" name="id" value="<?= $faq->id ?>">
            <?php endif; ?>

            <div class="mb-4">
                <label class="admin-form-label">Pregunta <span class="text-danger">*</span></label>
                <input type="text" name="pregunta" class="form-control admin-form-control" required
                       placeholder="¿Cuál es el tiempo de entrega?" value="<?= htmlspecialchars($faq->pregunta ?? '') ?>">
            </div>

            <div class="mb-4">
                <label class="admin-form-label">Respuesta <span class="text-danger">*</span></label>
                <textarea name="respuesta" class="form-control admin-form-control" rows="5" required
                          placeholder="Escribe aquí la respuesta detallada..."><?= htmlspecialchars($faq->respuesta ?? '') ?></textarea>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label class="admin-form-label">Orden de aparición</label>
                    <input type="number" name="orden" class="form-control admin-form-control" min="0" value="<?= $faq->orden ?? 0 ?>">
                    <div class="form-text small">Un número menor aparece antes.</div>
                </div>
                <div class="col-sm-6 d-flex align-items-center">
                    <div class="form-check form-switch mt-4 pt-1">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" <?= (!isset($faq) || $faq->activo) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="activo">Visible en el sitio público</label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 py-3 shadow-sm">
                    <i class="bi bi-cloud-check-fill me-2"></i><?= isset($faq) ? 'Guardar Cambios' : 'Crear FAQ' ?>
                </button>
                <a href="<?= BASE_URL ?>/webfaq/index" class="btn btn-light rounded-pill fw-bold px-4 py-3">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
