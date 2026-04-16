<?php
// Phase 3 — Load saved addresses for display
$addrModel = new StoreAddress();
$my_addresses = $addrModel->getByUser($_SESSION['identity']->id);
?>
<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="display-5 fw-bold text-dark mb-2">Mis Datos</h1>
            <p class="text-muted">Gestiona tu información personal y tus direcciones de envío.</p>
        </div>
    </div>

    <?php if(isset($_SESSION['user_update']) && $_SESSION['user_update'] == 'complete'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
            <div>Tus datos se han actualizado correctamente.</div>
        </div>
    <?php elseif(isset($_SESSION['user_update']) && $_SESSION['user_update'] == 'failed'): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>Error al actualizar tus datos. Por favor, revisa la información.</div>
        </div>
    <?php endif; ?>
    <?php Utils::deleteSession('user_update'); ?>

    <div class="row g-5">
        <!-- Left: Personal Info -->
        <div class="col-lg-7">
            <div class="card shadow rounded-4 border-0 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <span class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-person-vcard text-primary"></i>
                        </span>
                        Información de la Cuenta
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?=base_url?>storeuser/save_changes" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Nombre</label>
                                <input type="text" name="nombre" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none" value="<?=isset($_SESSION['identity']->nombre) ? $_SESSION['identity']->nombre : ''?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Apellidos</label>
                                <input type="text" name="apellidos" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none" value="<?=isset($_SESSION['identity']->apellidos) ? $_SESSION['identity']->apellidos : ''?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none" value="<?=$_SESSION['identity']->email?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Teléfono de Contacto</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-start-3"><i class="bi bi-telephone text-muted"></i></span>
                                <input type="tel" name="telefono" class="form-control form-control-lg bg-light border-0 rounded-end-3 shadow-none" value="<?=isset($_SESSION['identity']->telefono) ? htmlspecialchars($_SESSION['identity']->telefono) : ''?>" placeholder="Ej: 987 654 321">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Contraseña <span class="text-lowercase fw-normal">(Opcional)</span></label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light border-0 rounded-3 shadow-none" placeholder="Ingresa nueva solo si deseas cambiarla">
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-semibold text-muted small text-uppercase mb-3" style="letter-spacing: 0.5px;">Identidad Visual</label>
                            <div class="d-flex align-items-center bg-light p-3 rounded-4">
                                <div class="position-relative me-4">
                                    <?php if(isset($_SESSION['identity']->imagen) && !empty($_SESSION['identity']->imagen)): ?>
                                        <?php 
                                            $img = $_SESSION['identity']->imagen; 
                                            $img_src = (strpos($img, 'http') === 0) ? $img : base_url.'assets/img/users/'.$img;
                                        ?>
                                        <img src="<?=$img_src?>" class="rounded-circle shadow-sm border border-3 border-white" width="80" height="80" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-white d-flex align-items-center justify-content-center shadow-sm border border-3 border-white" style="width: 80px; height: 80px;">
                                            <i class="bi bi-person text-muted fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-white shadow-sm" style="width: 28px; height: 28px;">
                                        <i class="bi bi-camera-fill" style="font-size: 14px;"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="imagen" class="form-control form-control-sm border-0 bg-transparent shadow-none" style="font-size: 13px;">
                                    <small class="text-muted d-block mt-1">Formatos sugeridos: JPG, PNG, WEBP.</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm py-3 transition-all">
                                <i class="bi bi-save2 me-2"></i> ACTUALIZAR PERFIL
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right: Addresses Area -->
        <div class="col-lg-5">
            <div class="card shadow rounded-4 border-0 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <span class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-truck text-success"></i>
                        </span>
                        Libreta de Direcciones
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php if($my_addresses && $my_addresses->num_rows > 0): ?>
                        <div class="d-flex flex-column gap-3">
                        <?php while($addr = $my_addresses->fetch_object()): ?>
                            <div class="bg-light border border-white rounded-4 p-4 position-relative shadow-sm hover-shadow transition-all" style="border-width: 2px !important;">
                                <?php if($addr->es_principal): ?>
                                <span class="badge bg-success text-white position-absolute top-0 end-0 m-3 px-2 py-1" style="font-size: 0.65rem; border-radius: 6px;">DEFAULT</span>
                                <?php endif; ?>
                                
                                <div class="fw-bold text-dark mb-1 fs-5"><?=htmlspecialchars($addr->nombre_destinatario)?></div>
                                <div class="text-muted small mb-3"><i class="bi bi-phone-vibrate me-2"></i><?=htmlspecialchars($addr->telefono)?></div>
                                
                                <div class="bg-white rounded-3 p-3 mb-3 border border-light">
                                    <div class="text-dark fw-medium small mb-1"><i class="bi bi-geo-alt me-2 text-primary"></i>Dirección:</div>
                                    <div class="text-muted small"><?=htmlspecialchars($addr->direccion)?>, <?=htmlspecialchars($addr->ciudad)?>, <?=htmlspecialchars($addr->provincia)?></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="<?=base_url?>storeaddress/delete?id=<?=$addr->id?>" 
                                       class="btn btn-link link-danger p-0 text-decoration-none small fw-bold"
                                       onclick="return confirm('¿Eliminar esta dirección?');">
                                        <i class="bi bi-trash3 me-1"></i> Eliminar
                                    </a>
                                    <i class="bi bi-shield-check text-muted opacity-50"></i>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 bg-light rounded-4 border border-dashed text-muted">
                            <div class="mb-3">
                                <i class="bi bi-geo fs-1 opacity-25"></i>
                            </div>
                            <h6 class="fw-bold">No hay direcciones</h6>
                            <p class="small mb-0 px-4">Tus direcciones guardadas aparecerán aquí después de tu primer pedido.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow rounded-4 border-0 overflow-hidden">
                <a href="<?=base_url?>storeorder/mis_pedidos" class="btn btn-dark btn-lg border-0 rounded-0 w-100 py-4 d-flex align-items-center justify-content-center transition-all bg-gradient">
                    <div>
                        <div class="fw-bold fs-5 mb-1"><i class="bi bi-bag-check-fill me-2 text-primary"></i> Historial de Compras</div>
                        <div class="small fw-normal opacity-50">Revisa el estado de tus pedidos anteriores</div>
                    </div>
                    <i class="bi bi-chevron-right ms-4 opacity-50"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.transition-all { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-shadow:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; }
.form-control-lg { min-height: 54px; }
.btn-primary { background: linear-gradient(135deg, var(--core-secondary), var(--core-primary)); border: none; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px var(--selection-bg) !important; filter: brightness(1.1); }
</style>