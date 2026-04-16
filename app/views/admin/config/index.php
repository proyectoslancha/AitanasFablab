<?php 
$page_title = "Configuración - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header">
    <h2><i class="bi bi-gear-fill text-primary me-2"></i>Configuración del Negocio</h2>
    <p>Administra los datos de la empresa, logo y mensajes del sistema.</p>
</div>

    <?php if(isset($_GET['msg'])): ?>
        <script>
            let msg = '<?= $_GET['msg'] ?>';
            if(msg === 'success') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Configuración guardada', showConfirmButton:false, timer:3000 });
            else if(msg === 'logo_deleted') Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Logo eliminado', showConfirmButton:false, timer:3000 });
        </script>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/config/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
        <div class="row g-4">

            <!-- LEFT: Company Data -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h6 class="fw-bold text-uppercase text-muted small mb-4 tracking-wider">
                        <i class="bi bi-building me-2 text-primary"></i>Datos de la Empresa
                    </h6>

                    <div class="row mb-4 g-3">
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Nombre / Razón Social *</label>
                            <input type="text" name="nombre" class="form-control form-control-lg bg-light border-0 rounded-3"
                                   value="<?= htmlspecialchars($datos['nombre']) ?>" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">RUC / NIT *</label>
                            <input type="text" name="ruc" class="form-control form-control-lg bg-light border-0 rounded-3"
                                   value="<?= htmlspecialchars($datos['ruc']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Dirección Fiscal</label>
                        <input type="text" name="direccion" class="form-control bg-light border-0 rounded-3"
                               value="<?= htmlspecialchars($datos['direccion']) ?>" placeholder="Calle, Número, Ciudad">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Teléfono</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="telefono" class="form-control bg-light border-0 rounded-end-3"
                                       value="<?= htmlspecialchars($datos['telefono']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-0 rounded-end-3"
                                       value="<?= htmlspecialchars($datos['email']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Mensaje al Pie del Ticket</label>
                        <textarea name="mensaje" class="form-control bg-light border-0 rounded-3" rows="3"
                                  placeholder="Ej: Gracias por su compra. No se aceptan devoluciones."><?= htmlspecialchars($datos['mensaje_ticket']) ?></textarea>
                        <div class="form-text mt-1">Este texto aparece en los comprobantes de compra impresos.</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Logo Management -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-auto">
                    <h6 class="fw-bold text-uppercase text-muted small mb-4 tracking-wider">
                        <i class="bi bi-image me-2 text-primary"></i>Logo de la Empresa
                    </h6>

                    <!-- Current Logo Preview -->
                    <div class="text-center mb-4 p-4 bg-light rounded-4 position-relative" id="logo_preview_box" style="min-height: 160px;">
                        <?php if (!empty($datos['logo'])): ?>
                            <img src="<?= htmlspecialchars($datos['logo']) ?>" 
                                 id="logo_preview" 
                                 class="img-fluid rounded-3" 
                                 style="max-height: 140px; max-width: 100%; object-fit: contain;" 
                                 alt="Logo actual">
                            <div class="mt-3">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                    <i class="bi bi-check-circle me-1"></i> Logo activo
                                </span>
                            </div>
                        <?php else: ?>
                            <div id="logo_placeholder" class="d-flex flex-column align-items-center justify-content-center" style="min-height: 130px;">
                                <i class="bi bi-image fs-1 text-muted opacity-30 d-block mb-2"></i>
                                <small class="text-muted">Sin logo configurado</small>
                            </div>
                            <img src="" id="logo_preview" class="img-fluid rounded-3 d-none" 
                                 style="max-height: 140px; max-width: 100%; object-fit: contain;" alt="Vista previa">
                        <?php endif; ?>
                    </div>

                    <!-- Upload new logo -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">
                            <?= !empty($datos['logo']) ? 'Reemplazar logo' : 'Subir logo' ?>
                        </label>
                        <input type="file" name="logo" id="logo_input"
                               class="form-control bg-light border-0 rounded-3"
                               accept="image/png,image/jpeg,image/webp,image/svg+xml,image/gif"
                               onchange="previewLogo(this)">
                        <div class="form-text mt-2">PNG, JPG, SVG o WEBP. Recomendado: fondo transparente (PNG/SVG). Se subirá a Cloudinary.</div>
                    </div>

                    <!-- Delete logo button -->
                    <?php if (!empty($datos['logo'])): ?>
                        <div class="mt-3 pt-3 border-top border-light">
                            <button type="button" class="btn btn-outline-danger rounded-pill px-4 w-100 fw-medium"
                                    onclick="confirmarEliminarLogo()">
                                <i class="bi bi-trash me-2"></i>Eliminar Logo Actual
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /row -->

        <!-- Save Button -->
        <div class="mt-4 d-flex gap-3">
            <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-save me-2"></i> Guardar Configuración
            </button>
        </div>

    </form>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('logo_preview');
            const placeholder = document.getElementById('logo_placeholder');
            img.src = e.target.result;
            img.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function confirmarEliminarLogo() {
    Swal.fire({
        title: '¿Eliminar logo?',
        text: 'El logo será removido del sistema. Esta acción no borra el archivo de Cloudinary.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then(result => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASE_URL ?>/config/eliminarLogo';
        }
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>