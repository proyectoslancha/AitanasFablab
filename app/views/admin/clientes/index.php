<?php 
$page_title = "Gestión de Clientes - Aitanas Fablab";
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
        <h2><i class="bi bi-people text-primary me-2"></i>Gestión de Clientes</h2>
        <p>Clientes registrados en el sistema de ventas.</p>
    </div>
    <button class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCliente" onclick="prepararModal()">
        <i class="bi bi-person-plus me-1"></i>Nuevo Cliente
    </button>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Nombre / Razón Social</th>
                    <th>Documento</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($clientes)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-people fs-1 d-block mb-3 text-muted opacity-50"></i>
                        <h6 class="text-muted">No hay clientes registrados</h6>
                        <button class="btn btn-primary rounded-pill px-4 mt-2" data-bs-toggle="modal" data-bs-target="#modalCliente" onclick="prepararModal()">Agregar cliente</button>
                    </td>
                </tr>
                <?php else: foreach($clientes as $c): ?>
                <tr>
                    <td class="ps-4 text-muted small"><?= str_pad($c['id'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold flex-shrink-0" style="width:38px;height:38px;">
                                <?= strtoupper(substr($c['nombre'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($c['nombre']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border rounded-pill px-3"><?= htmlspecialchars($c['documento'] ?? '-') ?></span></td>
                    <td class="text-muted"><?= htmlspecialchars($c['telefono'] ?? '-') ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($c['correo'] ?? '-') ?></td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <?php if($c['id'] != 1): ?>
                            <button class="btn btn-light border btn-action" title="Editar"
                                    onclick="editarCliente(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['nombre'])) ?>', '<?= htmlspecialchars(addslashes($c['documento'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($c['telefono'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($c['correo'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($c['direccion'] ?? '')) ?>')">
                                <i class="bi bi-pencil text-warning"></i>
                            </button>
                            <?php else: ?>
                            <span class="badge badge-inactive rounded-pill px-3 py-2">Cliente web</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Cliente -->
<div class="modal fade" id="modalCliente" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                <h6 class="modal-title fw-bold" id="modalTitle"><i class="bi bi-person-plus me-2"></i>Nuevo Cliente</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCliente" action="<?= BASE_URL ?>/cliente/guardar" method="POST">
    <?= Utils::csrfField(); ?>
                <div class="modal-body p-4">
                    <input type="hidden" id="clienteId" name="id">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="admin-form-label">Nombre / Razón Social <span class="text-danger">*</span></label>
                            <input type="text" class="form-control admin-form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="col-md-4">
                            <label class="admin-form-label">DNI / RUC</label>
                            <input type="text" class="form-control admin-form-control" id="documento" name="documento">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Teléfono</label>
                            <input type="text" class="form-control admin-form-control" id="telefono" name="telefono">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Correo</label>
                            <input type="email" class="form-control admin-form-control" id="correo" name="correo">
                        </div>
                        <div class="col-12">
                            <label class="admin-form-label">Dirección</label>
                            <input type="text" class="form-control admin-form-control" id="direccion" name="direccion">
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
const modalCliente = new bootstrap.Modal(document.getElementById('modalCliente'));
const form = document.getElementById('formCliente');
const BASE_URL = '<?= BASE_URL ?>';

function prepararModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus me-2"></i>Nuevo Cliente';
    document.getElementById('btnGuardar').textContent = 'Guardar';
    form.action = '<?= BASE_URL ?>/cliente/guardar';
    document.getElementById('clienteId').value = '';
    form.reset();
}

function editarCliente(id, nombre, documento, telefono, correo, direccion) {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Editar Cliente';
    document.getElementById('btnGuardar').textContent = 'Actualizar';
    document.getElementById('clienteId').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('documento').value = documento;
    document.getElementById('telefono').value = (telefono === 'null') ? '' : telefono;
    document.getElementById('correo').value = (correo === 'null') ? '' : correo;
    document.getElementById('direccion').value = (direccion === 'null') ? '' : direccion;
    modalCliente.show();
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>