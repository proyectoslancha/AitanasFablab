<?php 
$page_title = "Galería Home - Web CMS";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-images text-primary me-2"></i>Galería Home</h2>
        <p>Gestiona las imágenes que aparecen en tu página principal.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio</a>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="bi bi-upload me-2"></i> Subir Imagen</button>
    </div>
</div>

<!-- Mensajes de Alerta -->
<?php if(isset($_GET['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let msg = '<?= $_GET['msg'] ?>';
        if(msg === 'success') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Subida exitosa', showConfirmButton:false, timer:3000 });
        else if(msg === 'updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Actualizado', text:'Título modificado', showConfirmButton:false, timer:3000 });
        else if(msg === 'deleted') Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Eliminado', text:'Imagen borrada', showConfirmButton:false, timer:3000 });
        else if(msg === 'invalid_file') Swal.fire({ icon:'error', title:'Error', text:'Formato inválido. Usa JPG, PNG o WEBP.', confirmButtonColor:'#EF4444' });
        else if(msg === 'upload_error') Swal.fire({ icon:'error', title:'Error', text:'No se pudo mover el archivo al servidor.', confirmButtonColor:'#EF4444' });
        else if(msg === 'status_updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Estado actualizado', showConfirmButton:false, timer:3000 });
    });
</script>
<?php endif; ?>

<div class="admin-card card">
    <div class="p-4 p-xl-5">
        <?php if(empty($imagenes)): ?>
            <div class="text-center py-5">
                <i class="bi bi-image fs-1 text-muted mb-3 d-block opacity-50"></i>
                <h6 class="fw-bold text-dark">No hay imágenes en la galería</h6>
                <p class="text-muted small">Sube tu primera imagen corporativa para mostrarla en el inicio.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($imagenes as $img): ?>
                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative group" style="border: 1px solid #e2e8f0 !important;">
                            <div class="position-relative bg-light" style="height: 200px;">
                                <?php if(strpos($img['imagen_url'], 'http') === 0): ?>
                                    <img src="<?= htmlspecialchars($img['imagen_url']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($img['titulo']) ?>">
                                <?php else: ?>
                                    <img src="<?= BASE_URL ?>/<?= htmlspecialchars($img['imagen_url']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($img['titulo']) ?>">
                                <?php endif; ?>
                                
                                <!-- Status Badge -->
                                <div class="position-absolute top-0 start-0 m-3" style="z-index: 10;">
                                    <?php if($img['activo']): ?>
                                        <span class="badge badge-active shadow-sm px-3 py-2 rounded-pill"><i class="bi bi-eye-fill me-1"></i>Público</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactive shadow-sm px-3 py-2 rounded-pill"><i class="bi bi-eye-slash-fill me-1"></i>Oculto</span>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Hover Overlay Actions -->
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center hover-opacity-100 transition-all rounded-top-4" style="background: rgba(15,23,42,0.85); z-index: 20; backdrop-filter: blur(2px);">
                                    <?php if($img['activo']): ?>
                                        <a href="<?= BASE_URL ?>/webgaleria/estado/<?= $img['id'] ?>/0" class="btn btn-sm btn-light border-0 rounded-pill mb-2 px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" style="width: 140px; justify-content: center;"><i class="bi bi-eye-slash fs-5"></i> Ocultar</a>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>/webgaleria/estado/<?= $img['id'] ?>/1" class="btn btn-sm btn-primary border-0 rounded-pill mb-2 px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" style="width: 140px; justify-content: center;"><i class="bi bi-eye fs-5"></i> Mostrar</a>
                                    <?php endif; ?>
                                    
                                    <button class="btn btn-sm btn-light border-0 rounded-pill mb-2 px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" style="width: 140px; justify-content: center;" onclick="abrirEditModal(<?= $img['id'] ?>, '<?= htmlspecialchars(addslashes($img['titulo']), ENT_QUOTES) ?>')"><i class="bi bi-pencil fs-5 text-warning"></i> Editar</button>
                                    <button onclick="confirmarEliminar(<?= $img['id'] ?>)" class="btn btn-sm btn-danger border-0 rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" style="width: 140px; justify-content: center;"><i class="bi bi-trash fs-5"></i> Eliminar</button>
                                </div>
                            </div>
                            
                            <div class="card-body bg-light border-top py-3 text-center">
                                <h6 class="card-title fw-bold m-0 text-truncate text-dark small"><?= htmlspecialchars($img['titulo'] ?: 'Imagen sin título') ?></h6>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 rounded-top-4 p-4">
                <h6 class="modal-title fw-bold"><i class="bi bi-cloud-arrow-up me-2 fs-5"></i>Subir a Galería</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/webgaleria/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="admin-form-label">Título o Metadato <span class="text-muted fw-normal">(Opcional)</span></label>
                        <input type="text" name="titulo" class="form-control admin-form-control" placeholder="Ej: Equipo CNC trabajando">
                    </div>
                    
                    <label class="admin-form-label mb-2">Archivo de Imagen <span class="text-danger">*</span></label>
                    <div class="img-preview-box mb-3 d-none" id="previewGUpload_box">
                        <img src="" id="previewGUpload_img" alt="preview" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="img-upload-zone text-center p-4 rounded-4 position-relative" style="background:#f8fafc; border:2px dashed #cbd5e1; transition:all 0.2s;" id="upload_zone">
                        <input type="file" name="imagen" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor:pointer;" accept="image/png,image/jpeg,image/webp" required onchange="adminImgPreview(this, 'previewGUpload_img', 'upload_zone')">
                        <div id="previewGUpload">
                            <i class="bi bi-cloud-arrow-up text-primary fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">Arrastra una imagen o haz clic</h6>
                            <p class="small text-muted mb-0">Recomendado: 1920x1080px (JPG, PNG o WEBP).</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light p-4 rounded-bottom-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm"><i class="bi bi-upload me-2"></i> Subir y Publicar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-light border-bottom p-4 rounded-top-4">
                <h6 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square text-warning me-2 fs-5"></i>Editar Título</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/webgaleria/actualizar" method="POST">
    <?= Utils::csrfField(); ?>
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="admin-form-label">Título o Metadato</label>
                        <input type="text" name="titulo" id="edit_titulo" class="form-control admin-form-control" placeholder="Ej: Equipo CNC trabajando">
                    </div>
                </div>
                <div class="modal-footer border-top bg-light p-4 rounded-bottom-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm"><i class="bi bi-save me-2"></i> Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-opacity-100 { opacity: 0; }
.card.group:hover .hover-opacity-100 { opacity: 1; }
.img-upload-zone:hover { border-color: #2563eb !important; background-color: #f1f5f9 !important; }
.img-upload-zone.dragover { background-color: rgba(37,99,235,0.05) !important; border-color: #2563eb !important; border-width: 3px !important; }
</style>

<script>
// Drag over effect
document.querySelectorAll('.img-upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', e => { e.preventDefault(); zone.classList.remove('dragover'); });
    zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('dragover'); });
});

function abrirEditModal(id, titulo) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_titulo').value = titulo;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar imagen?',
        text: "Esta acción no se puede deshacer y se borrará del servidor.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `<?= BASE_URL ?>/webgaleria/eliminar/${id}`;
        }
    })
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
