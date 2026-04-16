<?php 
$page_title = "Portal Web (CMS) - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if (isset($msg)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if ('<?= $msg ?>' === 'success') {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Textos guardados correctamente', showConfirmButton: false, timer: 3000 });
    } else if ('<?= $msg ?>' === 'error') {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Error al guardar los cambios', showConfirmButton: false, timer: 3000 });
    }
});
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-globe text-primary me-2"></i>Gestor de Contenido Web</h2>
        <p>Modifica los textos estáticos, llamados a la acción y descripciones de la página principal.</p>
    </div>
    <a href="<?=BASE_URL?>/" target="_blank" class="btn btn-light border btn-sm fw-bold rounded-pill px-4 shadow-sm">
        <i class="bi bi-box-arrow-up-right me-2"></i>Ver Web
    </a>
</div>

<form action="<?=BASE_URL?>/webcms/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
    <div class="row g-4">
        
        <!-- Left Side: Navigation Tabs -->
        <div class="col-lg-3">
            <div class="admin-card card mb-4 sticky-top" style="top: 24px; z-index: 1;">
                <div class="p-3">
                    <div class="nav flex-column nav-pills custom-cms-tabs" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <?php 
                        $accordionIds = [
                            'hero' => '<i class="bi bi-image me-2"></i> Hero Section',
                            'stats' => '<i class="bi bi-bar-chart-steps me-2"></i> Métricas',
                            'services' => '<i class="bi bi-briefcase me-2"></i> Servicios B2B',
                            'catalog' => '<i class="bi bi-grid-3x3-gap me-2"></i> Catálogo / On-Demand',
                            'cta' => '<i class="bi bi-megaphone me-2"></i> Llamado a la Acción'
                        ];
                        $first = true;
                        foreach ($secciones as $seccion => $items): 
                            $tabId = "v-pills-" . $seccion;
                            $title = isset($accordionIds[$seccion]) ? $accordionIds[$seccion] : ucfirst($seccion);
                        ?>
                        <button class="nav-link text-start fw-medium mb-1 <?= $first ? 'active' : '' ?>" 
                                id="<?= $tabId ?>-tab" 
                                data-bs-toggle="pill" 
                                data-bs-target="#<?= $tabId ?>" 
                                type="button" role="tab" 
                                aria-controls="<?= $tabId ?>" 
                                aria-selected="<?= $first ? 'true' : 'false' ?>">
                            <?= $title ?>
                        </button>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Tab Content (Forms) -->
        <div class="col-lg-9">
            <div class="admin-card card">
                <div class="p-4 p-xl-5">
                    <div class="tab-content" id="v-pills-tabContent">
                        <?php 
                        $first = true;
                        foreach ($secciones as $seccion => $items): 
                            $tabId = "v-pills-" . $seccion;
                        ?>
                        <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $tabId ?>" role="tabpanel" aria-labelledby="<?= $tabId ?>-tab">
                            
                            <h4 class="fw-bold mb-4 text-dark border-bottom pb-3">Edición de Sección</h4>
                            
                            <div class="row g-4">
                                <?php 
                                // Separar llaves de visibilidad para mostrarlas arriba
                                $visibilityKey = null;
                                foreach ($items as $clave => $info) {
                                    if (strpos($clave, '_visible') !== false) {
                                        $visibilityKey = $clave;
                                        break;
                                    }
                                }
                                ?>

                                <?php if ($visibilityKey): ?>
                                <div class="col-12 mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4 bg-light border border-primary border-opacity-10">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-eye-slash-fill text-muted"></i>
                                            <label class="fw-bold text-dark m-0" for="<?= $visibilityKey ?>"><?= htmlspecialchars($items[$visibilityKey]['descripcion']) ?></label>
                                        </div>
                                        <div class="form-check form-switch custom-switch-lg">
                                            <input type="hidden" name="cms_data[<?= $visibilityKey ?>]" value="NO">
                                            <input class="form-check-input" type="checkbox" role="switch" id="<?= $visibilityKey ?>" 
                                                   name="cms_data[<?= $visibilityKey ?>]" value="SI" 
                                                   <?= $items[$visibilityKey]['valor'] === 'SI' ? 'checked' : '' ?>>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php foreach ($items as $clave => $info): 
                                    if (strpos($clave, '_visible') !== false) continue; // Saltar porque ya se mostró arriba
                                ?>
                                <div class="col-<?= ($clave === 'hero_image' || strlen($info['valor']) > 80) ? '12' : 'md-6' ?>">
                                    <div class="form-group">
                                        <label for="<?= $clave ?>" class="admin-form-label mb-2">
                                            <?= htmlspecialchars($info['descripcion']) ?>
                                            <span class="text-muted fw-normal ms-1 small">(<?= $clave ?>)</span>
                                        </label>
                                        
                                        <?php if ($clave === 'hero_image'): ?>
                                            <input type="hidden" name="cms_data[<?= $clave ?>]" value="<?= htmlspecialchars($info['valor']) ?>">
                                            
                                            <!-- Image Upload Zone con Preview -->
                                            <div class="img-upload-zone text-center p-4 rounded-4 mb-3 position-relative" style="background:#f8fafc; border:2px dashed #cbd5e1; transition:all 0.2s;">
                                                <input type="file" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor:pointer;" id="<?= $clave ?>" name="cms_image_<?= $clave ?>" accept="image/png,image/jpeg,image/webp" onchange="previewHero(this)">
                                                <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-2 d-block"></i>
                                                <h6 class="fw-bold text-dark mb-1">Cargar nueva imagen para el Hero</h6>
                                                <p class="small text-muted mb-0">Arrastra una imagen aquí o haz clic para buscar.</p>
                                                <p class="small text-muted mb-0 mt-1" style="font-size:0.7rem;">(Recomendado: 1920x1080px, WEBP o JPG optimizado)</p>
                                            </div>
                                            
                                            <?php if (!empty($info['valor'])): ?>
                                                <div class="mt-3 text-center rounded-4 overflow-hidden shadow-sm position-relative" style="background:#000; height: 180px;">
                                                    <img src="<?= htmlspecialchars($info['valor']) ?>" id="preview_hero_img" class="w-100 h-100" style="object-fit: cover; opacity: 0.8;" alt="Hero Actual">
                                                    <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-dark bg-opacity-75 text-white small">
                                                        <i class="bi bi-check-circle-fill text-success me-1"></i> Imagen activa actual
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            
                                        <?php elseif (strlen($info['valor']) > 80 || strpos($clave, 'descripcion') !== false): ?>
                                            <textarea class="form-control admin-form-control" id="<?= $clave ?>" name="cms_data[<?= $clave ?>]" rows="4" placeholder="Escribe aquí..."><?= htmlspecialchars($info['valor']) ?></textarea>
                                        <?php else: ?>
                                            <input type="text" class="form-control admin-form-control" id="<?= $clave ?>" name="cms_data[<?= $clave ?>]" value="<?= htmlspecialchars($info['valor']) ?>" placeholder="Escribe aquí...">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                        </div>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-0 py-4 px-xl-5 text-end rounded-bottom-4">
                    <button type="submit" class="btn btn-primary rounded-pill btn-lg px-5 fw-bold shadow-sm">
                        <i class="bi bi-save me-2"></i>Guardar Todos los Cambios
                    </button>
                    <p class="small text-muted mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Al guardar, se actualizarán todas las pestañas a la vez.</p>
                </div>
            </div>
        </div>

    </div>
</form>

<style>
/* Custom styled vertical tabs for CMS */
.custom-cms-tabs .nav-link {
    color: #64748b;
    border-radius: 12px;
    padding: 0.85rem 1.25rem;
    transition: all 0.2s ease;
    background: transparent;
}
.custom-cms-tabs .nav-link:hover {
    background-color: #f1f5f9;
    color: #334155;
}
.custom-cms-tabs .nav-link.active {
    background-color: rgba(37,99,235,0.1);
    color: #2563eb;
    font-weight: 700 !important;
}
.img-upload-zone:hover {
    border-color: #2563eb !important;
    background-color: #f1f5f9 !important;
}
.img-upload-zone.dragover {
    background-color: rgba(37,99,235,0.05) !important;
    border-color: #2563eb !important;
    border-width: 3px !important;
}
.custom-switch-lg .form-check-input {
    width: 3rem;
    height: 1.5rem;
    cursor: pointer;
}
</style>

<script>
// Live Image Preview for Hero Image Upload
function previewHero(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var previewImg = document.getElementById('preview_hero_img');
            if(previewImg) {
                previewImg.src = e.target.result;
            } else {
                // Si no existía imagen previa, creamos la estructura
                const wrap = document.createElement('div');
                wrap.className = 'mt-3 text-center rounded-4 overflow-hidden shadow-sm position-relative';
                wrap.style.cssText = 'background:#000; height: 180px;';
                wrap.innerHTML = `<img src="${e.target.result}" id="preview_hero_img" class="w-100 h-100" style="object-fit: cover; opacity: 0.8;" alt="Hero Preview">
                                  <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-primary bg-opacity-75 text-white small">
                                      <i class="bi bi-info-circle me-1"></i> Nueva imagen lista para guardar
                                  </div>`;
                input.parentNode.insertAdjacentElement('afterend', wrap);
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag over effect
document.querySelectorAll('.img-upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', e => { e.preventDefault(); zone.classList.remove('dragover'); });
    zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('dragover'); });
});
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
