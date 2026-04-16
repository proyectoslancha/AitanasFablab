<?php 
require_once '../app/views/admin/layout/admin_header.php'; 

// Identificar si estamos editando y extraer datos
$isEditing = isset($articulo);
$action_url = BASE_URL . '/webarticulo/guardar';
$id_val = $isEditing ? $articulo['id'] : '';
$titulo_val = $isEditing ? htmlspecialchars($articulo['titulo']) : '';
$resumen_val = $isEditing ? htmlspecialchars($articulo['resumen']) : '';
$contenido_val = $isEditing ? htmlspecialchars($articulo['contenido']) : '';
$estado_val = $isEditing ? $articulo['estado'] : 'publicado';
$img_portada = $isEditing ? $articulo['imagen_portada'] : '';
?>

<!-- TinyMCE CDN para el editor WYSIWYG -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<div class="container-fluid p-4 p-xl-5">
    
    <div class="mb-5 d-flex align-items-center">
        <a href="<?= BASE_URL ?>/webarticulo/index" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left fs-5 text-dark"></i>
        </a>
        <div>
            <h2 class="fw-bold m-0 text-dark tracking-tight"><?= $isEditing ? 'Editar Artículo' : 'Redactar Nuevo Artículo' ?></h2>
            <p class="text-muted mt-1 mb-0">Escribe y maquetiza tu publicación para el blog.</p>
        </div>
    </div>

    <form action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
        <?php if($isEditing): ?>
            <input type="hidden" name="id" value="<?= $id_val ?>">
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Columna Principal (Editor) -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 border-light rounded-4 h-100">
                    <div class="card-body p-4 p-xl-5">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Título del Artículo <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control form-control-lg bg-light border-0 fs-5" placeholder="Escribe un título atrapante..." value="<?= $titulo_val ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Resumen / Bajada <span class="text-muted fw-normal">(Opcional)</span></label>
                            <textarea name="resumen" class="form-control bg-light border-0" rows="3" placeholder="Breve introducción que aparecerá en la tarjeta del blog..."><?= $resumen_val ?></textarea>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold text-dark">Contenido Principal <span class="text-danger">*</span></label>
                            <textarea id="editorContenido" name="contenido"><?= $contenido_val ?></textarea>
                        </div>

                    </div>
                </div>
            </div>
            
            <!-- Columna Lateral (Ajustes y Publicación) -->
            <div class="col-lg-4">
                
                <!-- Tarjeta de Publicación -->
                <div class="card shadow-sm border-0 border-light rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom border-light py-3">
                        <h6 class="fw-bold m-0"><i class="bi bi-send text-primary me-2"></i> Publicación</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Estado de Visibilidad</label>
                            <select name="estado" class="form-select bg-light border-0">
                                <option value="publicado" <?= $estado_val == 'publicado' ? 'selected' : '' ?>>🌐 Publicado (Visible en web)</option>
                                <option value="borrador" <?= $estado_val == 'borrador' ? 'selected' : '' ?>>🔒 Borrador (Solo Admin)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-cloud-arrow-up me-2"></i> <?= $isEditing ? 'Guardar Cambios' : 'Publicar Ahora' ?>
                        </button>
                    </div>
                </div>

                <!-- Tarjeta de Imagen de Portada -->
                <div class="card shadow-sm border-0 border-light rounded-4">
                    <div class="card-header bg-white border-bottom border-light py-3">
                        <h6 class="fw-bold m-0"><i class="bi bi-image text-primary me-2"></i> Imagen de Portada</h6>
                    </div>
                    <div class="card-body p-4 text-center">
                        
                        <div class="img-preview-box mb-3 <?= ($isEditing && !empty($img_portada)) ? '' : 'd-none' ?>" id="previewBlog_box" style="height: 180px;">
                            <?php if($isEditing && !empty($img_portada)): ?>
                                <?php $img_src = strpos($img_portada, 'http') === 0 ? $img_portada : BASE_URL . '/' . $img_portada; ?>
                                <img src="<?= htmlspecialchars($img_src) ?>" id="previewBlog_img" class="w-100 h-100 object-fit-cover" alt="Portada Actual">
                            <?php else: ?>
                                <img src="" id="previewBlog_img" class="w-100 h-100 object-fit-cover" alt="preview">
                            <?php endif; ?>
                        </div>

                        <div class="img-upload-zone" id="upload_zone_blog">
                            <input type="file" name="imagen_portada" id="img_upload" accept="image/png, image/jpeg, image/webp" 
                                   <?= !$isEditing ? 'required' : '' ?> onchange="adminImgPreview(this, 'previewBlog_img', 'upload_zone_blog')">
                            
                            <div class="text-secondary fw-bold mb-1" id="upload_placeholder">
                                <i class="bi bi-cloud-arrow-up fs-4 d-block mb-1 text-primary"></i>
                                Arrastra o haz clic aquí
                            </div>
                            <span class="small d-block text-muted mt-1">Recomendado: 1200x630px</span>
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
