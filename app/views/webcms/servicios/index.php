<?php 
$page_title = "Servicios Industriales - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
    <script>
        const msgs = {
            'success': { icon: 'success', title: 'Agregado', text: 'Servicio registrado correctamente.' },
            'updated': { icon: 'success', title: 'Actualizado', text: 'Información del servicio modificada.' },
            'deleted': { icon: 'info', title: 'Eliminado', text: 'Servicio eliminado permanentemente.' },
            'status_updated': { toast: true, position: 'top-end', icon: 'success', title: 'Visibilidad cambiada', showConfirmButton: false, timer: 3000 },
            'db_error': { icon: 'error', title: 'Error', text: 'Hubo un problema de conexión.' }
        };
        const m = msgs['<?= $_GET['msg'] ?>'];
        if(m) {
            document.addEventListener('DOMContentLoaded', () => {
                if(m.toast) Swal.fire(m);
                else Swal.fire({ ...m, confirmButtonColor: '#2563EB' });
            });
        }
    </script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-box-seam text-primary me-2"></i>Servicios Corporativos (Cards)</h2>
        <p>Gestiona las tarjetas de servicios que aparecen en la sección "Capacidades Industriales" del portal público.</p>
    </div>
    <a href="<?=BASE_URL?>/webservicio/crear" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Servicio
    </a>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 80px;">Ícono</th>
                    <th>Título & Configuración</th>
                    <th class="text-center" style="width: 140px;">Estado</th>
                    <th class="text-end pe-4" style="width: 150px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($servicios)): ?>
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <i class="bi bi-briefcase fs-1 d-block mb-3 text-muted opacity-50"></i>
                        <h6 class="text-muted">No hay servicios registrados.</h6>
                        <a href="<?=BASE_URL?>/webservicio/crear" class="btn btn-primary rounded-pill px-4 mt-2">Crear primer servicio</a>
                    </td>
                </tr>
                <?php else: foreach($servicios as $srv): ?>
                <tr class="<?= $srv['activo'] == 0 ? 'opacity-75 bg-light' : '' ?>">
                    <td class="ps-4">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:45px;height:45px;">
                            <i class="bi <?= htmlspecialchars($srv['icono']) ?> fs-5"></i>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($srv['titulo']) ?></div>
                        <p class="text-muted small mb-0 d-inline-block text-truncate" style="max-width:400px;">
                            <?= htmlspecialchars($srv['descripcion_corta']) ?>
                        </p>
                        <?php if(!empty($srv['precio_desde'])): ?>
                            <div class="mt-1"><span class="badge bg-light text-dark border">Precio: S/<?= number_format($srv['precio_desde'], 2) ?></span></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($srv['activo'] == 1): ?>
                            <span class="badge badge-active rounded-pill px-3 py-2">A la Vista</span>
                        <?php else: ?>
                            <span class="badge badge-inactive rounded-pill px-3 py-2">Oculto</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <a href="<?= BASE_URL ?>/webservicio/editar/<?= $srv['id'] ?>" class="btn btn-light border btn-action" title="Editar">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/webservicio/estado/<?= $srv['id'] ?>/<?= $srv['activo'] == 1 ? '0' : '1' ?>" 
                               class="btn btn-light border btn-action" 
                               title="<?= $srv['activo'] == 1 ? 'Ocultar' : 'Mostrar' ?>">
                                <i class="bi <?= $srv['activo'] == 1 ? 'bi-eye-slash text-secondary' : 'bi-eye text-success' ?>"></i>
                            </a>
                            <button onclick="confirmarEliminar(<?= $srv['id'] ?>)" class="btn btn-light border btn-action" title="Eliminar">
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
function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar Servicio?',
        text: "Esta tarjeta y su información dejará de verse en la web pública. Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASE_URL ?>/webservicio/eliminar/' + id;
        }
    })
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
