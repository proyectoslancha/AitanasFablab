<?php 
$editing = $categoria !== null;
$page_title = ($editing ? 'Editar' : 'Nueva') . " Categoría - Panel Admin";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="container-fluid p-4 p-xl-5">

    <div class="d-flex align-items-center gap-3 mb-5">
        <a href="<?= BASE_URL ?>/categoriaadmin/index" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
        <div>
            <h2 class="fw-bold m-0 text-dark">
                <i class="bi bi-<?= $editing ? 'pencil-square' : 'plus-circle' ?> text-primary me-2"></i>
                <?= $editing ? 'Editar Categoría' : 'Nueva Categoría' ?>
            </h2>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4" style="max-width: 640px;">
        <form action="<?= BASE_URL ?>/categoriaadmin/guardar" method="POST">
    <?= Utils::csrfField(); ?>
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= $categoria->id ?>">
            <?php endif; ?>

            <!-- Nombre -->
            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">
                    Nombre de la Categoría *
                </label>
                <input type="text" name="nombre" 
                       class="form-control form-control-lg bg-light border-0 rounded-3"
                       value="<?= htmlspecialchars($editing ? $categoria->nombre : '') ?>"
                       placeholder="Ej: Impresión 3D, Corte Láser..."
                       required autofocus>
            </div>

            <!-- Descripción -->
            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">
                    Descripción <span class="text-muted fw-normal">(opcional)</span>
                </label>
                <input type="text" name="descripcion" 
                       class="form-control bg-light border-0 rounded-3"
                       value="<?= htmlspecialchars($editing ? ($categoria->descripcion ?? '') : '') ?>"
                       placeholder="Breve descripción de esta categoría">
            </div>

            <!-- Ícono Bootstrap Icons -->
            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">
                    Ícono <span class="text-muted fw-normal">(Bootstrap Icon)</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0" id="icon_preview">
                        <i class="bi <?= htmlspecialchars($editing ? ($categoria->icono ?? 'bi-grid') : 'bi-grid') ?> fs-5 text-primary"></i>
                    </span>
                    <input type="text" name="icono" id="icono_input"
                           class="form-control bg-light border-0 rounded-end-3"
                           value="<?= htmlspecialchars($editing ? ($categoria->icono ?? 'bi-grid') : 'bi-grid') ?>"
                           placeholder="bi-grid"
                           oninput="previewIcon(this.value)">
                </div>
                <div class="form-text mt-2">
                    Busca íconos en <a href="https://icons.getbootstrap.com/" target="_blank">icons.getbootstrap.com</a>.
                    Ejemplos: <code>bi-printer</code>, <code>bi-scissors</code>, <code>bi-cpu</code>, <code>bi-layers</code>
                </div>
                <!-- Sugerencias rápidas -->
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <?php $sugeridos = ['bi-printer','bi-scissors','bi-cpu','bi-layers','bi-grid','bi-box-seam','bi-tools','bi-bezier2','bi-diagram-3','bi-camera']; ?>
                    <?php foreach ($sugeridos as $s): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                onclick="setIcon('<?= $s ?>')" title="<?= $s ?>">
                            <i class="bi <?= $s ?>"></i>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Estado (activo) solo en edición -->
            <?php if ($editing): ?>
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="activo" id="activo_check"
                           <?= ($categoria->activo ?? 1) ? 'checked' : '' ?> style="width:2.5em; height:1.3em;">
                    <label class="form-check-label fw-bold ms-2" for="activo_check">
                        Categoría activa (visible en el catálogo)
                    </label>
                </div>
            </div>
            <?php endif; ?>

            <!-- Acciones -->
            <div class="d-flex gap-3 mt-4 pt-2 border-top border-light">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                    <i class="bi bi-save me-2"></i><?= $editing ? 'Actualizar' : 'Crear Categoría' ?>
                </button>
                <a href="<?= BASE_URL ?>/categoriaadmin/index" class="btn btn-outline-secondary rounded-pill px-4">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewIcon(val) {
    const el = document.querySelector('#icon_preview i');
    el.className = 'bi ' + val.trim() + ' fs-5 text-primary';
}
function setIcon(icon) {
    document.getElementById('icono_input').value = icon;
    previewIcon(icon);
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
