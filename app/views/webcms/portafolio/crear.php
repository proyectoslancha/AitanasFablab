<?php 
require_once '../app/views/admin/layout/admin_header.php'; 

// Identificar si estamos editando y extraer datos
$isEditing = isset($proyecto);
$action_url = BASE_URL . '/webproyecto/guardar';
$id_val = $isEditing ? $proyecto['id'] : '';
$titulo_val = $isEditing ? htmlspecialchars($proyecto['titulo']) : '';
$cliente_val = $isEditing ? htmlspecialchars($proyecto['cliente']) : '';
$fecha_val = $isEditing ? $proyecto['fecha_proyecto'] : '';
$desc_val = $isEditing ? htmlspecialchars($proyecto['descripcion_corta']) : '';
$contenido_val = $isEditing ? htmlspecialchars($proyecto['contenido']) : '';
$estado_val = $isEditing ? $proyecto['estado'] : 'publicado';
$img_portada = $isEditing ? $proyecto['imagen_principal'] : '';
?>

<!-- TinyMCE CDN para el editor WYSIWYG -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<div class="container-fluid p-4 p-xl-5">
    
    <div class="mb-5 d-flex align-items-center">
        <a href="<?= BASE_URL ?>/webproyecto/index" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left fs-5 text-dark"></i>
        </a>
        <div>
            <h2 class="fw-bold m-0 text-dark tracking-tight"><?= $isEditing ? 'Editar Proyecto' : 'Añadir Caso de Éxito' ?></h2>
            <p class="text-muted mt-1 mb-0">Documenta el alcance y los resultados de este proyecto.</p>
        </div>
    </div>

    <form action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
        <?php if($isEditing): ?>
            <input type="hidden" name="id" value="<?= $id_val ?>">
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Columna Principal -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 border-light rounded-4 h-100 mb-4">
                    <div class="card-body p-4 p-xl-5">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Nombre del Proyecto <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control form-control-lg bg-light border-0 fs-5" placeholder="Ej: Prototipado Óseo para Clínica Providencia..." value="<?= $titulo_val ?>" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Cliente / Empresa <span class="text-muted fw-normal">(Opcional)</span></label>
                                <input type="text" name="cliente" class="form-control bg-light border-0" placeholder="Nombre Comercial..." value="<?= $cliente_val ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Fecha de Ejecución <span class="text-muted fw-normal">(Opcional)</span></label>
                                <input type="date" name="fecha_proyecto" class="form-control bg-light border-0" value="<?= $fecha_val ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">El Reto / Descripción Corta <span class="text-muted fw-normal">(Opcional)</span></label>
                            <textarea name="descripcion_corta" class="form-control bg-light border-0" rows="3" placeholder="Resume el problema que el cliente quería resolver en 2 líneas..."><?= $desc_val ?></textarea>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold text-dark">Desarrollo Completo <span class="text-danger">*</span></label>
                            <textarea id="editorContenido" name="contenido"><?= $contenido_val ?></textarea>
                        </div>

                    </div>
                </div>
            </div>
            
            <!-- Columna Lateral -->
            <div class="col-lg-4">
                
                <!-- Tarjeta de Publicación -->
                <div class="card shadow-sm border-0 border-light rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom border-light py-3">
                        <h6 class="fw-bold m-0"><i class="bi bi-send text-primary me-2"></i> Visibilidad</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Estado en Portafolio</label>
                            <select name="estado" class="form-select bg-light border-0">
                                <option value="publicado" <?= $estado_val == 'publicado' ? 'selected' : '' ?>>🌐 Público (Visible en web)</option>
                                <option value="borrador" <?= $estado_val == 'borrador' ? 'selected' : '' ?>>🔒 Oculto (Solo Admin)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-cloud-arrow-up me-2"></i> <?= $isEditing ? 'Guardar Cambios' : 'Añadir al Portafolio' ?>
                        </button>
                    </div>
                </div>

                <!-- Tarjeta de Imagen Principal -->
                <div class="card shadow-sm border-0 border-light rounded-4">
                    <div class="card-header bg-white border-bottom border-light py-3">
                        <h6 class="fw-bold m-0"><i class="bi bi-image text-primary me-2"></i> Hero Image</h6>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="img-preview-box mb-3 <?= ($isEditing && !empty($img_portada)) ? '' : 'd-none' ?>" id="previewProy_box" style="height: 180px;">
                            <?php if($isEditing && !empty($img_portada)): ?>
                                <?php $img_src = strpos($img_portada, 'http') === 0 ? $img_portada : BASE_URL . '/' . $img_portada; ?>
                                <img src="<?= htmlspecialchars($img_src) ?>" id="previewProy_img" class="w-100 h-100 object-fit-cover" alt="Portada Actual">
                            <?php else: ?>
                                <img src="" id="previewProy_img" class="w-100 h-100 object-fit-cover" alt="preview">
                            <?php endif; ?>
                        </div>

                        <div class="img-upload-zone" id="upload_zone_proy">
                            <input type="file" name="imagen_principal" id="img_upload" accept="image/png, image/jpeg, image/webp" 
                                   <?= !$isEditing ? 'required' : '' ?> onchange="adminImgPreview(this, 'previewProy_img', 'upload_zone_proy')">
                            
                            <div class="text-secondary fw-bold mb-1" id="upload_placeholder">
                                <i class="bi bi-images fs-4 d-block mb-1 text-primary"></i>
                                Arrastra o haz clic aquí
                            </div>
                            <span class="small d-block text-muted mt-1">Recomendado: 1200x800px</span>
                            <?php if(!$isEditing): ?><span class="badge bg-danger mt-2">Requerida</span><?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<style>
/* Utilities for TinyMCE overrides */
.tox-tinymce { border-radius: 12px !important; border-color: #e2e8f0 !important; }
</style>

<script>
    // Inicializar TinyMCE
    tinymce.init({
        selector: '#editorContenido',
        height: 500,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
        'bold italic forecolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'link image media | removeformat | h2 h3 | help',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; font-size: 16px; color: #333; line-height: 1.6; } h2, h3 { color: #0f172a; font-weight: 700; }'
    });
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
