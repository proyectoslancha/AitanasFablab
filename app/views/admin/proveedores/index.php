<?php 
$page_title = "Gestión de Proveedores - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Acción realizada correctamente', showConfirmButton: false, timer: 3200, timerProgressBar: true });
});
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-truck text-primary me-2"></i>Gestión de Proveedores</h2>
        <p>Empresas y distribuidores que abastecen el inventario.</p>
    </div>
    <button class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalProveedor" onclick="prepararModal()">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Proveedor
    </button>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Razón Social</th>
                    <th>RUC</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($proveedores)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-truck fs-1 d-block mb-3 text-muted opacity-50"></i>
                        <h6 class="text-muted">No hay proveedores registrados</h6>
                        <button class="btn btn-primary rounded-pill px-4 mt-2" data-bs-toggle="modal" data-bs-target="#modalProveedor" onclick="prepararModal()">Agregar proveedor</button>
                    </td>
                </tr>
                <?php else: foreach($proveedores as $p): ?>
                <tr>
                    <td class="ps-4 text-muted small"><?= str_pad($p['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-15 text-warning fw-bold flex-shrink-0" style="width:38px;height:38px;">
                                <?= strtoupper(substr($p['razon_social'], 0, 1)) ?>
                            </div>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($p['razon_social']) ?></span>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border rounded-pill px-3"><?= htmlspecialchars($p['ruc']) ?></span></td>
                    <td class="text-muted"><?= htmlspecialchars($p['telefono'] ?? '-') ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($p['email'] ?? $p['correo'] ?? '-') ?></td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <button class="btn btn-light border btn-action" title="Editar"
                                    onclick="editarProveedor(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['razon_social'])) ?>', '<?= htmlspecialchars(addslashes($p['ruc'])) ?>', '<?= htmlspecialchars(addslashes($p['telefono'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($p['correo'] ?? $p['email'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($p['direccion'] ?? '')) ?>')">
                                <i class="bi bi-pencil text-warning"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Proveedor -->
<div class="modal fade" id="modalProveedor" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                <h6 class="modal-title fw-bold" id="modalTitle"><i class="bi bi-truck me-2"></i>Nuevo Proveedor</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formProveedor" action="<?= BASE_URL ?>/proveedor/guardar" method="POST">
    <?= Utils::csrfField(); ?>
                <div class="modal-body p-4">
                    <input type="hidden" id="proveedorId" name="id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="admin-form-label">Razón Social <span class="text-danger">*</span></label>
                            <input type="text" class="form-control admin-form-control" id="razon_social" name="razon_social" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">RUC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control admin-form-control" id="ruc" name="ruc" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Teléfono</label>
                            <input type="text" class="form-control admin-form-control" id="telefono" name="telefono">
                        </div>
                        <div class="col-12">
                            <label class="admin-form-label">Correo Electrónico</label>
                            <input type="email" class="form-control admin-form-control" id="correo" name="correo">
                        </div>
                        <div class="col-12">
                            <label class="admin-form-label">Dirección</label>
                            <textarea class="form-control admin-form-control" id="direccion" name="direccion" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4 p-4">
                    <button type="button" class="btn btn-light rounded-pill fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 shadow-sm" id="btnGuardar">
                        <i class="bi bi-check-lg me-1"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modalProveedor = new bootstrap.Modal(document.getElementById('modalProveedor'));
const form = document.getElementById('formProveedor');

function prepararModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-truck me-2"></i>Nuevo Proveedor';
    document.getElementById('btnGuardar').textContent = 'Guardar';
    document.getElementById('proveedorId').value = '';
    form.reset();
}

function editarProveedor(id, razon_social, ruc, telefono, correo, direccion) {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Editar Proveedor';
    document.getElementById('btnGuardar').textContent = 'Actualizar';
    document.getElementById('proveedorId').value = id;
    document.getElementById('razon_social').value = razon_social;
    document.getElementById('ruc').value = ruc;
    document.getElementById('telefono').value = (telefono === 'null') ? '' : telefono;
    document.getElementById('correo').value = (correo === 'null') ? '' : correo;
    document.getElementById('direccion').value = (direccion === 'null') ? '' : direccion;
    modalProveedor.show();
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>