<?php 
require_once '../app/views/admin/layout/admin_header.php'; 
$isEdit = isset($servicio);
?>

<div class="admin-page-header d-flex align-items-center gap-3">
    <a href="<?= BASE_URL ?>/webservicio/index" class="btn btn-light border rounded-circle shadow-sm d-flex justify-content-center align-items-center" style="width:40px;height:40px;">
        <i class="bi bi-arrow-left text-dark"></i>
    </a>
    <div>
        <h2><?= $isEdit ? 'Editar Servicio' : 'Nuevo Servicio' ?></h2>
        <p>Esta información se renderiza en la sección "Capacidades Industriales" de la portada.</p>
    </div>
</div>

<div class="admin-card card">
    <div class="p-4 p-xl-5">
        <form action="<?= BASE_URL ?>/webservicio/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
            <?php if($isEdit): ?>
                <input type="hidden" name="id" value="<?= $servicio['id'] ?>">
            <?php endif; ?>
            
            <div class="row g-4 mb-4">
                <!-- Título -->
                <div class="col-md-8">
                    <label class="admin-form-label">Título del Servicio <span class="text-danger">*</span></label>
                    <input type="text" name="titulo" class="form-control admin-form-control fw-bold" required 
                           value="<?= $isEdit ? htmlspecialchars($servicio['titulo']) : '' ?>" 
                           placeholder="Ej: Fabricación Aditiva Avanzada">
                </div>
                
                <!-- Ícono -->
                <div class="col-md-4">
                    <label class="admin-form-label">Ícono <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-primary"><i class="bi bi-bootstrap-fill"></i></span>
                        <input type="text" name="icono" class="form-control admin-form-control" required 
                               value="<?= $isEdit ? htmlspecialchars($servicio['icono']) : 'bi-box-seam' ?>" 
                               placeholder="Ej: bi-cpu" style="border-radius:0 10px 10px 0;">
                    </div>
                    <div class="form-text mt-1">Nombre de clase <a href="https://icons.getbootstrap.com/" target="_blank" class="text-decoration-underline text-primary">Bootstrap Icons</a>.</div>
                </div>
                
                <!-- Descripción Corta -->
                <div class="col-12">
                    <label class="admin-form-label">Descripción Corta (Card principal) <span class="text-danger">*</span></label>
                    <textarea name="descripcion_corta" class="form-control admin-form-control" rows="2" required 
                              placeholder="Resumen visible en la tarjeta de presentación..."><?= $isEdit ? htmlspecialchars($servicio['descripcion_corta']) : '' ?></textarea>
                </div>

                <!-- Descripción Larga -->
                <div class="col-12">
                    <label class="admin-form-label">Descripción Larga / Proceso y Requisitos <span class="text-muted fw-normal">(Opcional)</span></label>
                    <textarea name="descripcion_larga" class="form-control admin-form-control" rows="4" 
                              placeholder="Explica el proceso, qué necesita el cliente para solicitar, tiempos estimados, etc."><?= $isEdit ? htmlspecialchars($servicio['descripcion_larga'] ?? '') : '' ?></textarea>
                    <div class="form-text">Aparece en la página individual de servicios como instrucciones extendidas.</div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <!-- Precio & WhatsApp -->
                <div class="col-md-5">
                    <label class="admin-form-label">Precio "Desde" (S/)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 fw-bold">S/</span>
                        <input type="number" step="0.01" name="precio_desde" class="form-control admin-form-control fw-bold"
                               value="<?= $isEdit ? htmlspecialchars($servicio['precio_desde'] ?? '') : '' ?>"
                               placeholder="Ej: 25.00" style="border-radius:0 10px 10px 0;">
                    </div>
                    <div class="form-text">Si está vacío, mostrará "Cotizar proyecto".</div>
                </div>

                <div class="col-md-7">
                    <label class="admin-form-label">Mensaje en WhatsApp (Prellenado)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-success"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" name="whatsapp_msg" class="form-control admin-form-control"
                               value="<?= $isEdit ? htmlspecialchars($servicio['whatsapp_msg'] ?? '') : '' ?>"
                               placeholder="Hola! Quiero cotizar..." style="border-radius:0 10px 10px 0;">
                    </div>
                    <div class="form-text">Texto dinámico opcional enviado directo al asesor B2B.</div>
                </div>
            </div>

            <!-- Imagen -->
            <div class="row g-4 border-top border-light pt-4 mb-4">
                <div class="col-12">
                    <label class="admin-form-label mb-3">Fotografía / Imagen Representativa <span class="text-muted fw-normal">(Opcional)</span></label>
                    <div class="d-flex flex-column flex-md-row gap-4 align-items-center">
                        
                        <!-- Preview Box -->
                        <div class="img-preview-box flex-shrink-0" id="previewSrv" style="width:260px;height:180px;">
                            <?php if ($isEdit && !empty($servicio['imagen'])): ?>
                                <?php $img_s = (strpos($servicio['imagen'],'http')===0) ? $servicio['imagen'] : BASE_URL.'/assets/img/servicios/'.$servicio['imagen']; ?>
                                <img src="<?= htmlspecialchars($img_s) ?>" class="w-100 h-100" style="object-fit:cover;" alt="Current Image">
                            <?php else: ?>
                                <div class="img-preview-placeholder w-100 h-100">
                                    <i class="bi bi-image fs-1 mb-2 text-muted opacity-50"></i>
                                    <p class="mb-0 small text-muted">1920x1080px</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Upload Input -->
                        <div class="flex-grow-1 w-100">
                            <div class="img-upload-zone text-center p-4 rounded-4 position-relative" style="background:#f8fafc; border:2px dashed #cbd5e1; transition:all 0.2s;">
                                <input type="file" name="imagen" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor:pointer;" accept="image/png,image/jpeg,image/webp" onchange="adminImgPreview(this, 'previewSrv')">
                                <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-2 d-block"></i>
                                <h6 class="fw-bold text-dark mb-1">Cargar nueva imagen para el servicio</h6>
                                <p class="small text-muted mb-0">Arrastra una imagen aquí o haz clic para buscar.</p>
                                <p class="small text-muted mb-0 mt-1" style="font-size:0.7rem;">(Recomendado: 1920x1080px, WEBP o JPG optimizado)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-top border-light d-flex justify-content-end gap-3">
                <a href="<?= BASE_URL ?>/webservicio/index" class="btn btn-light border px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">Cancelar</a>
                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-check-lg me-2"></i><?= $isEdit ? 'Actualizar Información' : 'Publicar Servicio' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.img-upload-zone:hover { border-color: #2563eb !important; background-color: #f1f5f9 !important; }
.img-upload-zone.dragover { background-color: rgba(37,99,235,0.05) !important; border-color: #2563eb !important; border-width: 3px !important; }
.img-preview-box { border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc; }
.img-preview-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f1f5f9; }
</style>

<script>
// Drag over effect
document.querySelectorAll('.img-upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', e => { e.preventDefault(); zone.classList.remove('dragover'); });
    zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('dragover'); });
});
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
