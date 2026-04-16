<?php 
$page_title = "Gestión de Usuarios - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Acción realizada correctamente', showConfirmButton: false, timer: 3200, timerProgressBar: true });
});
</script>
<?php elseif(isset($_GET['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Error al realizar la acción', showConfirmButton: false, timer: 3200, timerProgressBar: true });
});
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-people-fill text-primary me-2"></i>Gestión de Usuarios</h2>
        <p>Administradores y vendedores con acceso al sistema.</p>
    </div>
    <button class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUsuario" onclick="prepararModal()">
        <i class="bi bi-person-plus-fill me-1"></i>Nuevo Usuario
    </button>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Usuario</th>
                    <th>Email (Login)</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($usuarios)): ?>
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="bi bi-people fs-1 d-block mb-3 text-muted opacity-50"></i>
                        <h6 class="text-muted">No hay usuarios registrados</h6>
                    </td>
                </tr>
                <?php else: foreach($usuarios as $u): ?>
                <tr class="<?= $u['activo'] == 0 ? 'opacity-50 bg-light' : '' ?>">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold flex-shrink-0" style="width:38px;height:38px;">
                                <?= strtoupper(substr($u['nombre'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($u['nombre']) ?></div>
                                <small class="text-muted text-uppercase" style="font-size: .7rem;">ID: <?= str_pad($u['id'], 3, '0', STR_PAD_LEFT) ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 <?= $u['rol'] == 'admin' ? 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25' : 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' ?> text-uppercase" style="font-size: .75rem;">
                            <i class="bi <?= $u['rol'] == 'admin' ? 'bi-shield-lock-fill' : 'bi-person-badge-fill' ?> me-1"></i><?= $u['rol'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if($u['activo'] == 1): ?>
                            <span class="badge badge-active rounded-pill px-3 py-2">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-inactive rounded-pill px-3 py-2">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <button class="btn btn-light border btn-action" title="Editar"
                                onclick="editarUsuario(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nombre'])) ?>', '<?= htmlspecialchars(addslashes($u['email'])) ?>', '<?= $u['rol'] ?>')">
                                <i class="bi bi-pencil text-warning"></i>
                            </button>

                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <?php if($u['activo'] == 1): ?>
                                    <a href="<?= BASE_URL ?>/usuario/cambiarEstado/<?= $u['id'] ?>/0" class="btn btn-light border btn-action" title="Desactivar">
                                        <i class="bi bi-person-x-fill text-danger"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/usuario/cambiarEstado/<?= $u['id'] ?>/1" class="btn btn-light border btn-action" title="Activar">
                                        <i class="bi bi-person-check-fill text-success"></i>
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn btn-light border btn-action opacity-25" title="No puedes cambiar tu propio estado" disabled>
                                    <i class="bi bi-slash-circle"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                <h6 class="modal-title fw-bold" id="modalTitle"><i class="bi bi-person-plus-fill me-2"></i>Nuevo Usuario</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUsuario" action="<?= BASE_URL ?>/usuario/guardar" method="POST">
    <?= Utils::csrfField(); ?>
                <div class="modal-body p-4">
                    <input type="hidden" id="usuarioId" name="id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="admin-form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control admin-form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Email (Login) <span class="text-danger">*</span></label>
                            <input type="email" class="form-control admin-form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Rol <span class="text-danger">*</span></label>
                            <select class="form-select admin-form-control" id="rol" name="rol" required>
                                <option value="vendedor">Vendedor</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="admin-form-label" id="labelPassword">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control admin-form-control" id="password" name="password" required>
                            <div class="form-text mt-1 text-muted" id="helpPassword"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4 p-4">
                    <button type="button" class="btn btn-light rounded-pill fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 shadow-sm" id="btnGuardar">
                        <i class="bi bi-check-lg me-1"></i>Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modalUsuario = new bootstrap.Modal(document.getElementById('modalUsuario'));
const form = document.getElementById('formUsuario');
const labelPassword = document.getElementById('labelPassword');
const inputPassword = document.getElementById('password');
const helpPassword = document.getElementById('helpPassword');

function prepararModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2"></i>Nuevo Usuario';
    document.getElementById('btnGuardar').innerHTML = '<i class="bi bi-check-lg me-1"></i>Guardar Usuario';
    document.getElementById('usuarioId').value = '';
    
    inputPassword.required = true;
    labelPassword.innerHTML = 'Contraseña <span class="text-danger">*</span>';
    helpPassword.innerText = '';
    form.reset();
}

function editarUsuario(id, nombre, email, rol) {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Editar Usuario';
    document.getElementById('btnGuardar').innerHTML = '<i class="bi bi-check-lg me-1"></i>Actualizar Usuario';

    document.getElementById('usuarioId').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('email').value = email;
    document.getElementById('rol').value = rol;

    inputPassword.required = false;
    inputPassword.value = '';
    labelPassword.innerHTML = 'Nueva Contraseña (Opcional)';
    helpPassword.innerText = 'Dejar vacío si no desea cambiar la contraseña actual.';
    
    modalUsuario.show();
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>