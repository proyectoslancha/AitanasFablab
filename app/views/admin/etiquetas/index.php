<?php 
$page_title = "Generador de Etiquetas - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex align-items-center gap-3">
    <div>
        <h2><i class="bi bi-upc-scan text-primary me-2"></i>Generador de Etiquetas</h2>
        <p>Selecciona productos y genera las etiquetas/códigos de barras para imprimir.</p>
    </div>
</div>

<form action="<?= BASE_URL ?>/etiqueta/generar" method="POST" target="_blank">
    <?= Utils::csrfField(); ?>
    <div class="admin-card card">
        <div class="card-header-bar d-flex justify-content-between align-items-center">
            <span><i class="bi bi-printer"></i> Selección de Productos</span>
            <button type="submit" class="btn btn-warning text-dark rounded-pill fw-bold px-4 shadow-sm" id="btnGenerar" disabled>
                <i class="bi bi-printer-fill me-1"></i>Generar PDF
            </button>
        </div>
        <div class="table-responsive">
            <table class="table admin-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-center" style="width:50px;">
                            <input type="checkbox" class="form-check-input" onclick="toggleAll(this)" title="Seleccionar todos">
                        </th>
                        <th>Producto</th>
                        <th>Precio Venta</th>
                        <th>Código Principal</th>
                        <th style="width:140px;">Cant. Etiquetas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($productos)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-boxes fs-1 d-block mb-3 text-muted opacity-50"></i>
                            <h6 class="text-muted">No hay productos activos para etiquetar</h6>
                        </td>
                    </tr>
                    <?php else: foreach($productos as $p): if($p['activo'] == 1): ?>
                    <tr>
                        <td class="ps-4 text-center">
                            <input type="checkbox" name="productos[]" value="<?= $p['id'] ?>" class="form-check-input chk-prod">
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($p['nombre']) ?></div>
                            <small class="text-muted">ID: <?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></small>
                        </td>
                        <td class="fw-bold text-primary">S/ <?= number_format($p['precio_venta'], 2) ?></td>
                        <td>
                            <code class="badge bg-light text-dark border rounded-pill px-3 fw-normal" style="font-size:.8rem;">
                                <?= !empty($p['codigo_barras_base']) ? htmlspecialchars($p['codigo_barras_base']) : str_pad($p['id'], 8, '0', STR_PAD_LEFT) ?>
                            </code>
                        </td>
                        <td>
                            <input type="number" name="cantidad[<?= $p['id'] ?>]" class="form-control admin-form-control text-center input-cantidad fw-bold py-2" value="1" min="1" disabled style="max-width:100px;">
                        </td>
                    </tr>
                    <?php endif; endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</form>

<script>
document.querySelectorAll('.chk-prod').forEach(checkbox => {
    const inputCantidad = checkbox.closest('tr').querySelector('.input-cantidad');
    checkbox.addEventListener('change', function() {
        inputCantidad.disabled = !this.checked;
        if (this.checked && inputCantidad.value < 1) inputCantidad.value = 1;
        actualizarBoton();
    });
});

function toggleAll(source) {
    document.querySelectorAll('.chk-prod').forEach(chk => {
        chk.checked = source.checked;
        chk.dispatchEvent(new Event('change'));
    });
}

function actualizarBoton() {
    const count = document.querySelectorAll('.chk-prod:checked').length;
    const btn = document.getElementById('btnGenerar');
    btn.disabled = count === 0;
    btn.innerHTML = count > 0 
        ? `<i class="bi bi-printer-fill me-1"></i>Generar PDF (${count} producto${count > 1 ? 's' : ''})`
        : '<i class="bi bi-printer-fill me-1"></i>Generar PDF';
}

document.addEventListener('DOMContentLoaded', actualizarBoton);
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>