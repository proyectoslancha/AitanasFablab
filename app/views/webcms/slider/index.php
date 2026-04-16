<?php 
$page_title = "Slider Principal - Web CMS";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-images text-primary me-2"></i>Slider Principal</h2>
        <p>Gestiona las diapositivas del carrusel que aparecen en la parte superior de tu portal web.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio</a>
        <a href="<?= BASE_URL ?>/webslider/crear" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-plus-lg me-2"></i> Nueva Diapositiva</a>
    </div>
</div>

<?php if(isset($_GET['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let msg = '<?= $_GET['msg'] ?>';
        if(msg === 'success') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Guardado correctamente', showConfirmButton:false, timer:3000 });
        else if(msg === 'deleted') Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Diapositiva eliminada', showConfirmButton:false, timer:3000 });
        else if(msg === 'status_updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Estado actualizado', showConfirmButton:false, timer:2500 });
    });
</script>
<?php endif; ?>

<div class="admin-card card">
    <div class="p-4 p-xl-5">
        <?php if(empty($slides)): ?>
            <div class="text-center py-5">
                <i class="bi bi-collection-play fs-1 text-muted d-block mb-3 opacity-50"></i>
                <h6 class="fw-bold text-dark">Sin diapositivas</h6>
                <p class="text-muted small">Crea tu primera diapositiva para activar el slider en el portal web.</p>
                <a href="<?= BASE_URL ?>/webslider/crear" class="btn btn-primary rounded-pill px-5 mt-3 shadow-sm">Crear Diapositiva</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($slides as $slide): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border border-light shadow-sm rounded-4 overflow-hidden h-100" style="transition: transform 0.2s;">
                        <!-- Slide Preview Image -->
                        <div class="position-relative" style="height: 220px; background: #0f172a;">
                            <?php $img = strpos($slide['imagen_url'], 'http') === 0 ? $slide['imagen_url'] : BASE_URL . '/' . $slide['imagen_url']; ?>
                            <img src="<?= htmlspecialchars($img) ?>" class="w-100 h-100 object-fit-cover opacity-75" alt="<?= htmlspecialchars($slide['titulo']) ?>">
                            
                            <!-- Gradient Overlay -->
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-end p-4" style="background: linear-gradient(to top, rgba(15,23,42,0.95) 0%, rgba(15,23,42,0.4) 50%, rgba(15,23,42,0.1) 100%);">
                                <h5 class="text-white fw-bold mb-2 lh-sm" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5);"><?= htmlspecialchars($slide['titulo']) ?></h5>
                                <p class="text-white text-opacity-75 small mb-0 lh-sm" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= htmlspecialchars($slide['descripcion']) ?></p>
                            </div>

                            <!-- Badges -->
                            <div class="position-absolute top-0 end-0 m-3 d-flex gap-2">
                                <span class="badge bg-dark bg-opacity-75 border border-secondary shadow-sm px-2 py-1"><i class="bi bi-sort-numeric-down me-1"></i><?= $slide['orden'] ?></span>
                                <?php if($slide['activo']): ?>
                                    <span class="badge bg-success bg-opacity-90 shadow-sm px-2 py-1"><i class="bi bi-eye-fill me-1"></i>Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-90 shadow-sm px-2 py-1"><i class="bi bi-eye-slash-fill me-1"></i>Oculto</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
                            <a href="<?= BASE_URL ?>/webslider/editar/<?= $slide['id'] ?>" class="btn btn-sm btn-light border rounded-pill px-4 fw-bold text-dark shadow-sm hover-bg-light transition-all d-flex align-items-center">
                                <i class="bi bi-pencil text-warning me-2"></i>Editar
                            </a>
                            <div class="d-flex gap-2">
                                <?php if($slide['activo']): ?>
                                    <a href="<?= BASE_URL ?>/webslider/estado/<?= $slide['id'] ?>/0" class="btn btn-sm btn-light border rounded-circle shadow-sm hover-bg-light transition-all d-flex align-items-center justify-content-center" style="width:34px; height:34px;" title="Ocultar">
                                        <i class="bi bi-eye-slash-fill text-secondary"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/webslider/estado/<?= $slide['id'] ?>/1" class="btn btn-sm btn-light border rounded-circle shadow-sm hover-bg-light transition-all d-flex align-items-center justify-content-center" style="width:34px; height:34px;" title="Mostrar">
                                        <i class="bi bi-eye-fill text-success"></i>
                                    </a>
                                <?php endif; ?>
                                <button onclick="confirmarEliminar(<?= $slide['id'] ?>)" class="btn btn-sm btn-light border rounded-circle shadow-sm hover-bg-light transition-all d-flex align-items-center justify-content-center" style="width:34px; height:34px;" title="Eliminar">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.hover-bg-light:hover { background-color: #f8fafc !important; border-color: #cbd5e1 !important; }
</style>

<script>
function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar diapositiva?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then(result => {
        if (result.isConfirmed) window.location.href = `<?= BASE_URL ?>/webslider/eliminar/${id}`;
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
