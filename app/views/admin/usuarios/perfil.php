<?php 
$page_title = "Mi Perfil - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>
        <div class="admin-page-header">
            <h2 class="mb-1"><i class="bi bi-person-gear text-primary me-2"></i>Mi Perfil de Usuario</h2>
            <p class="text-muted mb-0">Gestiona tu información personal y credenciales de acceso.</p>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible border-0 rounded-4 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> Contraseña actualizada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <?php if($_GET['error'] == 'mismatch'): ?>
                <div class="alert alert-warning alert-dismissible border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i> Las nuevas contraseñas no coinciden.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif($_GET['error'] == 'wrong_pass'): ?>
                <div class="alert alert-danger alert-dismissible border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-x-circle-fill me-2"></i> La contraseña actual es incorrecta.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-7">
                <div class="admin-card card h-100">
                    <div class="card-header bg-transparent border-bottom px-4 py-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-shield-lock text-primary me-2"></i>Credenciales de Acceso</h6>
                    </div>
                    <div class="card-body p-4 p-xl-5">
                        <form action="<?= BASE_URL ?>/perfil/guardar" method="POST">
    <?= Utils::csrfField(); ?>
                            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label for="nombre" class="admin-form-label">Nombre Completo</label>
                                    <input type="text" class="form-control admin-form-control bg-light" id="nombre" name="nombre" value="<?= $usuario['nombre'] ?>" readonly>
                                </div>
                                <div class="col-sm-6">
                                    <label for="email" class="admin-form-label">Usuario (Login)</label>
                                    <input type="text" class="form-control admin-form-control bg-light" id="email" name="email" value="<?= $usuario['email'] ?>" readonly>
                                </div>
                            </div>
                            
                            <hr class="border-light my-4">
                            
                            <h6 class="mb-3 fw-bold text-dark">Cambiar Contraseña</h6>

                            <div class="mb-3">
                                <label for="clave_actual" class="admin-form-label"><span class="text-danger">*</span> Contraseña Actual</label>
                                <input type="password" name="clave_actual" class="form-control admin-form-control" required placeholder="Requerido para guardar cambios">
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label for="clave_nueva" class="admin-form-label">Nueva Contraseña</label>
                                    <input type="password" name="clave_nueva" class="form-control admin-form-control" placeholder="Mínimo 6 caracteres" minlength="6">
                                </div>
                                <div class="col-sm-6">
                                    <label for="clave_confirmar" class="admin-form-label">Confirmar Nueva Contraseña</label>
                                    <input type="password" name="clave_confirmar" class="form-control admin-form-control" placeholder="Repite la nueva clave" minlength="6">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm w-100">
                                    <i class="bi bi-save me-2"></i> Actualizar Contraseña
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="admin-card card h-100">
                    <div class="card-header bg-transparent border-bottom px-4 py-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Detalles de la Cuenta</h6>
                    </div>
                    <div class="card-body p-4 p-xl-5">
                        
                        <div class="d-flex align-items-center mb-4 pb-4 border-bottom">
                            <div class="bg-primary rounded-circle d-flex justify-content-center align-items-center me-3 text-white fw-bold shadow-sm" style="width: 60px; height: 60px; font-size: 1.8rem;">
                                <?= substr($usuario['nombre'] ?? 'U', 0, 1) ?>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($usuario['nombre']) ?></h5>
                                <div class="text-muted small"><?= htmlspecialchars($usuario['email']) ?></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="admin-form-label">Rol de Acceso</label>
                            <div class="mt-2">
                                <span class="badge <?= $usuario['rol'] == 'admin' ? 'bg-danger' : 'bg-primary' ?> bg-opacity-10 <?= $usuario['rol'] == 'admin' ? 'text-danger' : 'text-primary' ?> rounded-pill px-3 py-2 fw-bold text-uppercase shadow-sm border">
                                    <i class="bi bi-person-badge me-1"></i><?= $usuario['rol'] ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="admin-form-label">Estado de la cuenta</label>
                            <div class="mt-2">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold shadow-sm border">
                                    <i class="bi bi-check-circle-fill me-1"></i>Activo
                                </span>
                            </div>
                        </div>

                        <div class="alert bg-light border-0 rounded-4 mt-auto">
                            <div class="d-flex gap-3">
                                <i class="bi bi-lightbulb text-warning fs-4"></i>
                                <small class="text-muted">
                                    Como <strong><?= ucfirst($usuario['rol']) ?></strong>, tienes acceso a las funciones asignadas por el sistema. Si necesitas cambiar tu nombre o correo base, contacta a soporte técnico.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>