<?php 
$page_title = "Portafolio de Proyectos - Web CMS";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let msg = '<?= $_GET['msg'] ?>';
        if(msg === 'created') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Publicado', showConfirmButton:false, timer:3000 });
        else if(msg === 'updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Actualizado', text:'Los cambios fueron guardados', showConfirmButton:false, timer:3000 });
        else if(msg === 'deleted') Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Eliminado', text:'El proyecto fue borrado', showConfirmButton:false, timer:3000 });
        else if(msg === 'status_updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Estado actualizado', showConfirmButton:false, timer:3000 });
        else if(msg === 'error') Swal.fire({ icon:'error', title:'Error', text:'Hubo un problema procesando tu solicitud.', confirmButtonColor:'#EF4444' });
    });
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-briefcase text-primary me-2"></i>Portafolio B2B</h2>
        <p>Gestiona los casos de éxito y proyectos destacados mostrados en la web pública.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio</a>
        <a href="<?= BASE_URL ?>/webproyecto/crear" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-plus-lg me-2"></i> Añadir Proyecto</a>
    </div>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Proyecto</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($proyectos)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-award fs-1 text-muted opacity-50 mb-3 d-block"></i>
                            <h6 class="fw-bold text-dark">Aún no hay proyectos en el portafolio</h6>
                            <p class="text-muted small">Destaca tus casos de éxito y soluciones corporativas.</p>
                            <a href="<?= BASE_URL ?>/webproyecto/crear" class="btn btn-primary rounded-pill px-4 mt-2 shadow-sm">Añadir Caso de Éxito</a>
                        </td>
                    </tr>
                <?php else: foreach($proyectos as $proy): ?>
                    <tr class="<?= $proy['estado'] != 'publicado' ? 'opacity-75 bg-light' : '' ?>">
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0" style="width:70px; height:50px; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                                    <?php if($proy['imagen_principal']): ?>
                                        <?php $img_path = strpos($proy['imagen_principal'], 'http') === 0 ? $proy['imagen_principal'] : BASE_URL . '/' . $proy['imagen_principal']; ?>
                                        <img src="<?= htmlspecialchars($img_path) ?>" alt="Portada" class="w-100 h-100 object-fit-cover">
                                    <?php else: ?>
                                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-muted">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($proy['titulo']) ?></div>
                                    <small class="text-muted">/proyectos/<?= htmlspecialchars($proy['slug']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if($proy['cliente']): ?>
                                <span class="badge bg-light text-dark border shadow-sm px-3 py-2 rounded-pill"><i class="bi bi-buildings me-1 text-muted"></i><?= htmlspecialchars($proy['cliente']) ?></span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-muted small fw-medium"><i class="bi bi-calendar3 me-1"></i> <?= $proy['fecha_proyecto'] ? date('d M, Y', strtotime($proy['fecha_proyecto'])) : 'No definida' ?></div>
                        </td>
                        <td class="text-center">
                            <?php if($proy['estado'] == 'publicado'): ?>
                                <span class="badge badge-active rounded-pill px-3 py-2">Público</span>
                            <?php else: ?>
                                <span class="badge badge-inactive rounded-pill px-3 py-2">Oculto</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1 flex-nowrap">
                                <a href="<?= BASE_URL ?>/webproyecto/editar/<?= $proy['id'] ?>" class="btn btn-light border btn-action" title="Editar">
                                    <i class="bi bi-pencil text-warning"></i>
                                </a>
                                
                                <?php if($proy['estado'] == 'publicado'): ?>
                                    <a href="<?= BASE_URL ?>/webproyecto/estado/<?= $proy['id'] ?>/borrador" class="btn btn-light border btn-action" title="Ocultar (Borrador)">
                                        <i class="bi bi-eye-slash-fill text-secondary"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/webproyecto/estado/<?= $proy['id'] ?>/publicado" class="btn btn-light border btn-action" title="Publicar">
                                        <i class="bi bi-eye-fill text-success"></i>
                                    </a>
                                <?php endif; ?>

                                <button onclick="confirmarEliminar(<?= $proy['id'] ?>)" class="btn btn-light border btn-action" title="Eliminar">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar Proyecto?',
        text: "Moveremos este caso de éxito a la papelera. Esta acción no se deshace.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, borrar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then((result) => {
        if (result.isConfirmed) window.location.href = `<?= BASE_URL ?>/webproyecto/eliminar/${id}`;
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
