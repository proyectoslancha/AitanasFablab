<?php 
$page_title = "Blog / Noticias - Web CMS";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let msg = '<?= $_GET['msg'] ?>';
        if(msg === 'created') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Publicado exitosamente', showConfirmButton:false, timer:3000 });
        else if(msg === 'updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Guardado', text:'Los cambios fueron guardados', showConfirmButton:false, timer:3000 });
        else if(msg === 'deleted') Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Eliminado', text:'El artículo fue borrado', showConfirmButton:false, timer:3000 });
        else if(msg === 'status_updated') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Estado actualizado', showConfirmButton:false, timer:3000 });
        else if(msg === 'error') Swal.fire({ icon:'error', title:'Error', text:'Hubo un problema procesando tu solicitud.', confirmButtonColor:'#EF4444' });
    });
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-journal-text text-primary me-2"></i>Blog y Noticias</h2>
        <p>Gestiona las publicaciones, artículos técnicos y novedades de la empresa.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio</a>
        <a href="<?= BASE_URL ?>/webarticulo/crear" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-plus-lg me-2"></i> Redactar Artículo</a>
    </div>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Título del Artículo</th>
                    <th>Estadísticas</th>
                    <th>Fecha</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($articulos)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-journal-x fs-1 text-muted opacity-50 mb-3 d-block"></i>
                            <h6 class="fw-bold text-dark">No hay artículos publicados</h6>
                            <p class="text-muted small">Empieza a nutrir tu blog creando el primero.</p>
                            <a href="<?= BASE_URL ?>/webarticulo/crear" class="btn btn-primary rounded-pill px-4 mt-2 shadow-sm">Redactar Ahora</a>
                        </td>
                    </tr>
                <?php else: foreach($articulos as $art): ?>
                    <tr class="<?= $art['estado'] != 'publicado' ? 'opacity-75 bg-light' : '' ?>">
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="flex-shrink-0" style="width:70px; height:50px; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                                    <?php if($art['imagen_portada']): ?>
                                        <?php $img_path = strpos($art['imagen_portada'], 'http') === 0 ? $art['imagen_portada'] : BASE_URL . '/' . $art['imagen_portada']; ?>
                                        <img src="<?= htmlspecialchars($img_path) ?>" alt="Portada" class="w-100 h-100 object-fit-cover">
                                    <?php else: ?>
                                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-muted">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($art['titulo']) ?></div>
                                    <small class="text-muted">/blog/<?= htmlspecialchars($art['slug']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border shadow-sm px-2 py-1"><i class="bi bi-eye text-primary me-1"></i> <?= $art['visitas'] ?> vistas</span>
                        </td>
                        <td>
                            <div class="text-muted small fw-medium"><i class="bi bi-calendar3 me-1"></i> <?= date('d M, Y', strtotime($art['created_at'])) ?></div>
                        </td>
                        <td class="text-center">
                            <?php if($art['estado'] == 'publicado'): ?>
                                <span class="badge badge-active rounded-pill px-3 py-2">Publicado</span>
                            <?php else: ?>
                                <span class="badge badge-inactive rounded-pill px-3 py-2">Borrador</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1 flex-nowrap">
                                <a href="<?= BASE_URL ?>/webarticulo/editar/<?= $art['id'] ?>" class="btn btn-light border btn-action" title="Editar">
                                    <i class="bi bi-pencil text-warning"></i>
                                </a>
                                
                                <?php if($art['estado'] == 'publicado'): ?>
                                    <a href="<?= BASE_URL ?>/webarticulo/estado/<?= $art['id'] ?>/borrador" class="btn btn-light border btn-action" title="Ocultar (Pasar a Borrador)">
                                        <i class="bi bi-eye-slash-fill text-secondary"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/webarticulo/estado/<?= $art['id'] ?>/publicado" class="btn btn-light border btn-action" title="Publicar">
                                        <i class="bi bi-eye-fill text-success"></i>
                                    </a>
                                <?php endif; ?>

                                <button onclick="confirmarEliminar(<?= $art['id'] ?>)" class="btn btn-light border btn-action" title="Eliminar">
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
        title: '¿Eliminar Artículo?',
        text: "Esta acción borrará permanentemente la publicación del blog.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
    }).then((result) => {
        if (result.isConfirmed) window.location.href = `<?= BASE_URL ?>/webarticulo/eliminar/${id}`;
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
