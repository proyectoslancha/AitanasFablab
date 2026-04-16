<?php 
$page_title = "Categorías - Panel Admin";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-tags-fill text-primary me-2"></i>Categorías</h2>
        <p>Gestiona las categorías de productos del e-commerce.</p>
    </div>
    <a href="<?= BASE_URL ?>/categoriaadmin/crear" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>Nueva Categoría
    </a>
</div>

<!-- Alertas -->
<?php if (isset($_GET['msg'])): ?>
<script>
    const msgs = { guardado:'Categoría guardada correctamente.', eliminado:'Categoría eliminada.', estado_cambiado:'Estado actualizado.' };
    const msg = msgs['<?= $_GET['msg'] ?>'] || 'Operación completada.';
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({ toast:true, position:'top-end', icon:'success', title: msg, showConfirmButton:false, timer:3000 });
    });
</script>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
<script>
    const errores = {
        tiene_productos: 'No se puede eliminar: la categoría tiene <?= htmlspecialchars($_GET['count'] ?? '0') ?> producto(s) asignados. Cambia los productos de categoría primero.',
        nombre_requerido: 'El nombre de la categoría es requerido.'
    };
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({ icon:'warning', title:'No se puede eliminar', text: errores['<?= $_GET['error'] ?>'] || 'Error desconocido.' });
    });
</script>
<?php endif; ?>

<!-- Tabla de categorías -->
<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4 py-3" style="width:70px;">#</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lista)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="bi bi-tags fs-1 d-block mb-2 opacity-25"></i>
                        <h6 class="text-muted">Sin categorías aún.</h6>
                        <a href="<?= BASE_URL ?>/categoriaadmin/crear" class="btn btn-primary rounded-pill px-4 mt-2">Crear primera categoría</a>
                    </td>
                </tr>
                <?php else: foreach ($lista as $cat): ?>
                <tr>
                    <td class="ps-4 text-muted small"><?= str_pad($cat['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php $ic = htmlspecialchars($cat['icono'] ?? 'bi-grid'); ?>
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary flex-shrink-0" style="width:38px;height:38px;">
                                <i class="bi <?= $ic ?> fs-6"></i>
                            </div>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($cat['nombre']) ?></span>
                        </div>
                    </td>
                    <td class="text-muted small" style="max-width:320px;">
                        <?= !empty($cat['descripcion']) ? htmlspecialchars($cat['descripcion']) : '<span class="opacity-50">Sin descripción</span>' ?>
                    </td>
                    <td class="text-center">
                        <?php if (($cat['activo'] ?? 1)): ?>
                            <span class="badge badge-active rounded-pill px-3 py-2">Activa</span>
                        <?php else: ?>
                            <span class="badge badge-inactive rounded-pill px-3 py-2">Oculta</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <a href="<?= BASE_URL ?>/categoriaadmin/editar?id=<?= $cat['id'] ?>" class="btn btn-light border btn-action" title="Editar">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/categoria/toggleEstado?id=<?= $cat['id'] ?>" 
                               class="btn btn-light border btn-action"
                               title="<?= ($cat['activo'] ?? 1) ? 'Ocultar' : 'Activar' ?>">
                                <i class="bi <?= ($cat['activo'] ?? 1) ? 'bi-eye-slash text-secondary' : 'bi-eye text-success' ?>"></i>
                            </a>
                            <button class="btn btn-light border btn-action" title="Eliminar"
                                    onclick="confirmarEliminar(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['nombre'])) ?>')">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmarEliminar(id, nombre) {
    Swal.fire({
        title: '¿Eliminar categoría?',
        html: `La categoría <strong>"${nombre}"</strong> será eliminada permanentemente.<br><small class="text-muted">Solo puedes eliminarla si no tiene productos asignados.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then(r => { if (r.isConfirmed) window.location.href = '<?= BASE_URL ?>/categoriaadmin/eliminar?id=' + id; });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
