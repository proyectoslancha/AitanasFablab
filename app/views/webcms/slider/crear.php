<?php 
$page_title = ($slide ? 'Editar' : 'Nueva') . " Diapositiva - Web CMS";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="container-fluid p-4 p-xl-5">
    <div class="admin-page-header d-flex align-items-center gap-3 mb-4">
        <a href="<?= BASE_URL ?>/webslider/index" class="btn btn-light border bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
            <i class="bi bi-arrow-left text-secondary fs-5"></i>
        </a>
        <div>
            <h2 class="m-0">
                <i class="bi bi-<?= $slide ? 'pencil-square' : 'plus-circle' ?> text-primary me-2"></i>
                <?= $slide ? 'Editar Diapositiva' : 'Nueva Diapositiva' ?>
            </h2>
            <p class="text-muted mt-1 mb-0">Configura el contenido y la imagen del slide de portada.</p>
        </div>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] === 'no_image'): ?>
        <div class="alert alert-danger rounded-4 shadow-sm">Debes subir una imagen para el slider.</div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/webslider/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
        <input type="hidden" name="id" value="<?= $slide['id'] ?? '' ?>">
        <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($slide['imagen_url'] ?? '') ?>">
        
        <div class="row g-4">
            <!-- Left column: Text fields -->
            <div class="col-lg-7">
                <div class="admin-card card mb-4">
                    <div class="card-header-bar">
                        <i class="bi bi-card-text"></i> Contenido del Slide
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="admin-form-label">Título Principal *</label>
                            <input type="text" name="titulo" class="form-control admin-form-control form-control-lg" 
                                   value="<?= htmlspecialchars($slide['titulo'] ?? '') ?>" placeholder="Ej: Innovación sin Límites" required>
                        </div>

                        <div class="mb-4">
                            <label class="admin-form-label">Descripción / Subtítulo</label>
                            <textarea name="descripcion" rows="3" class="form-control admin-form-control" 
                                      placeholder="Descripción breve que aparecerá debajo del título"><?= htmlspecialchars($slide['descripcion'] ?? '') ?></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="admin-form-label">Enlace del Botón (URL)</label>
                                <input type="text" name="enlace" class="form-control admin-form-control" 
                                       value="<?= htmlspecialchars($slide['enlace'] ?? '') ?>" placeholder="Ej: /storecategory/ver?id=1">
                            </div>
                            <div class="col-md-4">
                                <label class="admin-form-label">Texto del Botón</label>
                                <input type="text" name="texto_boton" class="form-control admin-form-control" 
                                       value="<?= htmlspecialchars($slide['texto_boton'] ?? 'Saber más') ?>" placeholder="Saber más">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="admin-card card">
                    <div class="card-header-bar">
                        <i class="bi bi-gear-fill"></i> Configuración
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <label class="admin-form-label">Orden</label>
                                <input type="number" name="orden" class="form-control admin-form-control" 
                                       value="<?= $slide['orden'] ?? 0 ?>" min="0" max="99">
                                <div class="form-text small text-muted">Menor número = aparece primero</div>
                            </div>
                            <div class="col-md-8 d-flex align-items-center pt-3">
                                <div class="form-check form-switch ps-0 d-flex align-items-center gap-3">
                                    <input class="form-check-input" type="checkbox" role="switch" name="activo" id="activo_check"
                                           style="width: 3rem; height: 1.5rem;"
                                           <?= (!isset($slide) || $slide['activo']) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-bold cursor-pointer" for="activo_check">Visible en el portal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right column: Image upload -->
            <div class="col-lg-5">
                <div class="admin-card card h-100">
                    <div class="card-header-bar">
                        <i class="bi bi-image"></i> Imagen del Slide
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        
                        <div class="img-preview-box mb-4">
                            <?php if(!empty($slide['imagen_url'])): ?>
                                <?php $img = strpos($slide['imagen_url'], 'http') === 0 ? $slide['imagen_url'] : BASE_URL . '/' . $slide['imagen_url']; ?>
                                <img src="<?= htmlspecialchars($img) ?>" id="preview_img" alt="preview">
                                <div class="img-preview-placeholder d-none" id="preview_placeholder">
                                    <i class="bi bi-image text-muted opacity-50"></i>
                                    <div>1920 x 660 px</div>
                                </div>
                            <?php else: ?>
                                <img src="" id="preview_img" alt="preview" class="d-none">
                                <div class="img-preview-placeholder" id="preview_placeholder">
                                    <i class="bi bi-image text-muted opacity-50"></i>
                                    <div>1920 x 660 px</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <label class="admin-form-label">
                            <?= $slide ? 'Reemplazar Imagen' : 'Subir Imagen *' ?>
                        </label>
                        
                        <div class="img-upload-zone" id="upload_zone">
                            <div class="text-secondary fw-bold mb-1">
                                <i class="bi bi-cloud-arrow-up fs-4 d-block mb-1 text-primary"></i>
                                Arrastra o haz clic aquí
                            </div>
                            <small class="text-muted d-block">JPG, PNG o WEBP (Recomendado 1920x660)</small>
                            <input type="file" name="imagen" accept="image/png,image/jpeg,image/webp" 
                                   <?= $slide ? '' : 'required' ?>
                                   onchange="adminImgPreview(this, 'preview_img', 'preview_placeholder')">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-3">
            <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-check-lg me-2"></i><?= $slide ? 'Actualizar Diapositiva' : 'Publicar Diapositiva' ?>
            </button>
            <a href="<?= BASE_URL ?>/webslider/index" class="btn btn-outline-secondary rounded-pill px-4">Cancelar</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const zone = document.getElementById('upload_zone');
    const input = zone.querySelector('input[type="file"]');

    // Drag and drop styles for the upload zone
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        zone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        zone.addEventListener(eventName, () => zone.classList.add('drag-over'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        zone.addEventListener(eventName, () => zone.classList.remove('drag-over'), false);
    });

    zone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            input.files = files;
            adminImgPreview(input, 'preview_img', 'preview_placeholder');
        }
    }, false);
});
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
