<?php $page_title = "FAQs - Preguntas Frecuentes"; require_once '../app/views/admin/layout/admin_header.php'; ?>

<?php if(isset($msg) && $msg === 'saved'): ?>
<div class="alert alert-success alert-dismissible border-0 rounded-4 d-flex align-items-center gap-3 mb-4">
    <i class="bi bi-check-circle-fill fs-4 text-success"></i><div>FAQ guardada.</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php elseif(isset($msg) && $msg === 'deleted'): ?>
<div class="alert alert-warning alert-dismissible border-0 rounded-4 d-flex align-items-center gap-3 mb-4">
    <i class="bi bi-trash-fill fs-4"></i><div>FAQ eliminada.</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-patch-question text-primary me-2"></i>Preguntas Frecuentes</h2>
        <p>Las FAQs se muestran en la página de Contacto del portal público.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/storecontact/index" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio</a>
        <a href="<?= BASE_URL ?>/webfaq/crear" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-plus-lg me-2"></i> Nueva FAQ</a>
    </div>
</div>

<?php if(empty($faqs)): ?>
<div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm">
    <i class="bi bi-patch-question display-1 d-block mb-3 opacity-25"></i>
    <h5>Todavía no hay FAQs</h5>
    <p>Crea tu primera pregunta frecuente para mostrarla en el sitio público.</p>
    <a href="<?= BASE_URL ?>/webfaq/crear" class="btn btn-primary rounded-pill px-5 mt-2">Crear FAQ</a>
</div>
<?php else: ?>
<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Pregunta</th>
                    <th class="text-center">Orden</th>
                    <th class="text-center">Estado</th>
                    <th class="pe-4 text-end">Acciones</th>
                </tr>
            </thead>
        <tbody>
            <?php foreach($faqs as $f): ?>
            <tr>
                <td class="ps-4 text-muted"><?= $f->id ?></td>
                <td>
                    <span class="fw-semibold text-dark d-block"><?= htmlspecialchars($f->pregunta) ?></span>
                    <small class="text-muted"><?= mb_strimwidth(htmlspecialchars($f->respuesta), 0, 80, '...') ?></small>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-muted border"><?= $f->orden ?></span>
                </td>
                <td class="text-center">
                    <?php if($f->activo): ?>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i class="bi bi-eye me-1"></i>Visible</span>
                    <?php else: ?>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2"><i class="bi bi-eye-slash me-1"></i>Oculta</span>
                    <?php endif; ?>
                </td>
                <td class="pe-4 text-end">
                    <div class="d-flex justify-content-end gap-1 flex-nowrap">
                        <a href="<?= BASE_URL ?>/webfaq/editar?id=<?= $f->id ?>" class="btn btn-light border btn-action rounded-3" title="Editar">
                            <i class="bi bi-pencil text-warning"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/webfaq/eliminar?id=<?= $f->id ?>" class="btn btn-light border btn-action rounded-3" title="Eliminar" onclick="return confirm('¿Eliminar esta FAQ?')">
                            <i class="bi bi-trash text-danger"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
