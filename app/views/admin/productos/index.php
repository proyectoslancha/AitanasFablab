<?php 
$page_title = "Inventario - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<!-- SweetAlert messages -->
<?php if(isset($_GET['msg'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const msg = '<?= $_GET['msg'] ?>';
    const toastCfg = { toast: true, position: 'top-end', showConfirmButton: false, timer: 3200, timerProgressBar: true };
    if(msg === 'success')        Swal.fire({...toastCfg, icon:'success', title:'Producto registrado'});
    else if(msg === 'updated')   Swal.fire({...toastCfg, icon:'success', title:'Producto actualizado'});
    else if(msg === 'status_changed') Swal.fire({...toastCfg, icon:'info', title:'Estado actualizado'});
});
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-box-seam text-primary me-2"></i>Inventario</h2>
        <p>Gestión de productos, variantes y stock del catálogo.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/producto/exportar" class="btn btn-outline-success rounded-pill fw-bold px-4">
            <i class="bi bi-file-earmark-excel me-1"></i>Excel
        </a>
        <?php if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 'admin'): ?>
        <a href="<?= BASE_URL ?>/producto/crear" class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>Nuevo Producto
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="admin-card card">
    <div class="table-responsive">
        <table class="table admin-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Producto</th>
                    <th>Categoría</th>
                    <th>Precio Venta</th>
                    <th>Stock</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($productos)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-inboxes fs-1 text-muted d-block mb-3 opacity-50"></i>
                        <h6 class="text-muted fw-semibold">Inventario vacío</h6>
                        <p class="text-muted small mb-3">Aún no hay productos registrados.</p>
                        <a href="<?= BASE_URL ?>/producto/crear" class="btn btn-primary rounded-pill px-4">Crear primer producto</a>
                    </td>
                </tr>
                <?php else: foreach($productos as $p): ?>
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($p['nombre']) ?></div>
                        <small class="text-muted">ID: <?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill px-3">
                            <?= htmlspecialchars($p['categoria_nombre'] ?? 'General') ?>
                        </span>
                    </td>
                    <td class="fw-bold text-primary fs-6">S/ <?= number_format($p['precio_venta'], 2) ?></td>
                    <td>
                        <?php if($p['stock_total'] < 5): ?>
                            <span class="badge badge-warning rounded-pill px-3 py-2">
                                <i class="bi bi-exclamation-triangle me-1"></i><?= $p['stock_total'] ?> u.
                            </span>
                        <?php else: ?>
                            <span class="badge badge-active rounded-pill px-3 py-2">
                                <?= $p['stock_total'] ?> u.
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($p['activo'] == 1): ?>
                            <span class="badge badge-active rounded-pill px-3 py-2">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-inactive rounded-pill px-3 py-2">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-1 flex-nowrap">
                            <button class="btn btn-light border btn-action" 
                                    onclick="verVariantes(<?= $p['id'] ?>, '<?= htmlspecialchars($p['nombre']) ?>')" title="Ver variantes">
                                <i class="bi bi-eye text-primary"></i>
                            </button>
                            <button class="btn btn-light border btn-action" 
                                    onclick="verKardex(<?= $p['id'] ?>, '<?= htmlspecialchars($p['nombre']) ?>')" title="Trazabilidad">
                                <i class="bi bi-clipboard-data text-secondary"></i>
                            </button>
                            <?php if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 'admin'): ?>
                            <a href="<?= BASE_URL ?>/producto/editar/<?= $p['id'] ?>" class="btn btn-light border btn-action" title="Editar">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/producto/cambiarEstado/<?= $p['id'] ?>/<?= $p['activo'] == 1 ? 1 : 0 ?>" 
                               class="btn btn-light border btn-action" title="<?= $p['activo'] ? 'Desactivar' : 'Activar' ?>">
                                <i class="bi bi-toggle-<?= $p['activo'] ? 'on text-success' : 'off text-muted' ?>"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Variantes Modal -->
<div class="modal fade" id="modalVariantes" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-dark text-white rounded-top-4">
                <h6 class="modal-title fw-bold"><i class="bi bi-layers me-2"></i><span id="tituloVariantes"></span></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table admin-table mb-0">
                    <thead><tr><th>Medida</th><th>Color</th><th>Stock</th></tr></thead>
                    <tbody id="cuerpoTablaVariantes"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Kardex Modal -->
<div class="modal fade" id="modalKardex" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-dark text-white rounded-top-4">
                <h6 class="modal-title fw-bold"><i class="bi bi-clipboard-data me-2"></i>Trazabilidad: <span id="tituloKardex"></span></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table admin-table mb-0" style="font-size:.85rem;">
                    <thead><tr><th>Fecha</th><th>Usuario</th><th>Variante</th><th>Tipo</th><th>Cant.</th><th>Motivo</th></tr></thead>
                    <tbody id="cuerpoKardex"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const BASE_URL = '<?= BASE_URL ?>';
const modalVariantes = new bootstrap.Modal(document.getElementById('modalVariantes'));
const modalKardex = new bootstrap.Modal(document.getElementById('modalKardex'));

function verVariantes(id, nombre) {
    document.getElementById('tituloVariantes').textContent = nombre;
    const tbody = document.getElementById('cuerpoTablaVariantes');
    tbody.innerHTML = '<tr><td colspan="3" class="text-center p-3"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>';
    modalVariantes.show();
    fetch(`${BASE_URL}/producto/obtenerVariantes/${id}`).then(r => r.json()).then(d => {
        tbody.innerHTML = '';
        if(!d.length) { tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted p-3">Sin variantes registradas.</td></tr>'; return; }
        d.forEach(v => { tbody.innerHTML += `<tr><td>${v.talla}</td><td>${v.color}</td><td><span class="badge ${v.stock < 5 ? 'badge-warning' : 'badge-active'} rounded-pill px-3">${v.stock}</span></td></tr>`; });
    });
}

function verKardex(id, nombre) {
    document.getElementById('tituloKardex').textContent = nombre;
    const tbody = document.getElementById('cuerpoKardex');
    tbody.innerHTML = '<tr><td colspan="6" class="text-center p-3"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>';
    modalKardex.show();
    fetch(`${BASE_URL}/producto/historial/${id}`).then(r => r.json()).then(data => {
        tbody.innerHTML = '';
        if(!data.length) { tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-3">Sin movimientos registrados.</td></tr>'; return; }
        data.forEach(m => {
            const color = m.tipo === 'entrada' ? 'text-success' : 'text-danger';
            const signo = m.tipo === 'entrada' ? '+' : '-';
            tbody.innerHTML += `<tr><td>${m.fecha.substring(0,16)}</td><td>${m.usuario||'-'}</td><td><span class="badge bg-light text-dark border">${m.talla}/${m.color}</span></td><td class="${color} fw-bold text-uppercase">${m.tipo}</td><td class="fw-bold">${signo}${m.cantidad}</td><td>${m.descripcion}</td></tr>`;
        });
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>