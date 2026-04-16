<?php 
$page_title = "Ajuste de Inventario - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<?php if(isset($_GET['msg'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Movimiento registrado correctamente', showConfirmButton: false, timer: 3200, timerProgressBar: true });
});
</script>
<?php elseif(isset($_GET['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({ icon: 'error', title: 'Error al registrar', text: '<?= htmlspecialchars($_GET['error']) ?>', confirmButtonColor: '#EF4444' });
});
</script>
<?php endif; ?>

<div class="admin-page-header">
    <h2><i class="bi bi-arrow-down-up text-primary me-2"></i>Ajuste Manual de Inventario</h2>
    <p>Registra entradas (devoluciones) o salidas (mermas) del stock.</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card card">
            <div class="card-header-bar"><i class="bi bi-clipboard-plus"></i> Registrar Movimiento</div>
            <div class="p-4">
                <form action="<?= BASE_URL ?>/movimiento/guardar" method="POST" id="formAjuste">
    <?= Utils::csrfField(); ?>
                    <input type="hidden" name="id_variante" id="id_variante_submit" required>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6 position-relative">
                            <label class="admin-form-label">Buscar Producto / Variante</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0" style="border-radius:10px 0 0 10px;"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="buscador" class="form-control admin-form-control" style="border-radius:0 10px 10px 0; border-left:0;" autocomplete="off" placeholder="Escribe para buscar...">
                            </div>
                            <div id="resultados" style="position:absolute;z-index:1000;width:calc(100% - 1rem);left:.5rem;max-height:220px;overflow-y:auto;background:#fff;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.12);border:1px solid #e2e8f0;"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Producto Seleccionado</label>
                            <div id="productoSeleccionado" class="rounded-3 p-3 d-flex align-items-center gap-2" style="background:#f8fafc;border:1.5px solid #e2e8f0;min-height:48px;">
                                <i class="bi bi-box text-muted opacity-50 fs-4"></i>
                                <span class="text-muted small" id="productoTexto">Busca y selecciona un producto</span>
                            </div>
                        </div>
                    </div>

                    <hr class="border-light my-3">

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="admin-form-label">Tipo de Movimiento</label>
                            <select class="form-select admin-form-control" id="tipo" name="tipo" required>
                                <option value="salida">🔴 SALIDA (Merma)</option>
                                <option value="entrada">🟢 ENTRADA (Devolución)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="admin-form-label">Cantidad</label>
                            <input type="number" class="form-control admin-form-control fw-bold text-center" id="cantidad" name="cantidad" min="1" value="1" required disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-form-label">Motivo / Justificación</label>
                            <textarea name="motivo" class="form-control admin-form-control" id="motivo" rows="1" required disabled placeholder="Ej: Prenda dañada, Devolución de cliente..."></textarea>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 py-3 shadow-sm" id="btnGuardar" disabled>
                            <i class="bi bi-save me-2"></i>Registrar Movimiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info / Guide panel -->
    <div class="col-lg-4">
        <div class="admin-card card">
            <div class="card-header-bar"><i class="bi bi-info-circle"></i> Guía Rápida</div>
            <div class="p-4">
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill" style="background:rgba(239,68,68,.12);color:#DC2626;border:1px solid rgba(239,68,68,.2);">SALIDA</span>
                        <span class="fw-semibold small">Merma / Pérdida</span>
                    </div>
                    <p class="text-muted small mb-0">Usa este tipo cuando un producto se pierde, daña o se retira del inventario por cualquier razón.</p>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill" style="background:rgba(16,185,129,.12);color:#059669;border:1px solid rgba(16,185,129,.2);">ENTRADA</span>
                        <span class="fw-semibold small">Devolución / Ajuste</span>
                    </div>
                    <p class="text-muted small mb-0">Usa este tipo cuando un producto es devuelto o se necesita sumar stock sin registrar una compra formal.</p>
                </div>
                <hr class="border-light my-3">
                <p class="text-muted small"><i class="bi bi-info-circle me-1"></i>Todos los ajustes quedan registrados en el historial de trazabilidad de cada producto.</p>
            </div>
        </div>
    </div>
</div>

<script>
const BASE_URL = '<?= BASE_URL ?>';
const buscador = document.getElementById('buscador');
const resultados = document.getElementById('resultados');
const productoTexto = document.getElementById('productoTexto');
const productoSeleccionadoDiv = document.getElementById('productoSeleccionado');
const idVarianteSubmit = document.getElementById('id_variante_submit');
const cantidadInput = document.getElementById('cantidad');
const motivoTextarea = document.getElementById('motivo');
const btnGuardar = document.getElementById('btnGuardar');
const formAjuste = document.getElementById('formAjuste');
let maxStock = 0;

buscador.addEventListener('keyup', function() {
    const termino = this.value.trim();
    if (termino.length > 2) {
        fetch(`${BASE_URL}/ventas/buscar/${termino}`)
            .then(res => res.json())
            .then(data => {
                resultados.innerHTML = '';
                if(!data.length) {
                    resultados.innerHTML = '<div style="padding:.75rem 1rem;color:#94a3b8;font-size:.85rem;">Producto no encontrado</div>';
                    return;
                }
                data.forEach(p => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.style.cssText = 'display:block;width:100%;text-align:left;padding:.65rem 1rem;background:none;border:none;cursor:pointer;border-bottom:1px solid #f1f5f9;';
                    btn.onmouseover = () => btn.style.background = '#f8fafc';
                    btn.onmouseout  = () => btn.style.background = 'none';
                    btn.innerHTML = `<div style="font-weight:600;font-size:.875rem;">${p.nombre}</div>
                        <div style="font-size:.78rem;color:#94a3b8;">${p.talla} / ${p.color} &nbsp;•&nbsp; <span style="color:#2563eb;font-weight:600;">Stock: ${p.stock}</span></div>`;
                    btn.onclick = () => seleccionarVariante(p.variante_id, p.nombre, p.talla, p.color, p.stock);
                    resultados.appendChild(btn);
                });
            });
    } else { resultados.innerHTML = ''; }
});

window.seleccionarVariante = (id, nombre, talla, color, stock) => {
    resultados.innerHTML = '';
    buscador.value = '';
    idVarianteSubmit.value = id;
    maxStock = stock;
    const badgeColor = stock < 5 ? '#DC2626' : '#059669';
    productoTexto.innerHTML = `<strong>${nombre}</strong> — ${talla}/${color} &nbsp;<span style="background:rgba(37,99,235,.1);color:#2563eb;border:1px solid rgba(37,99,235,.2);border-radius:20px;padding:2px 10px;font-size:.78rem;font-weight:700;">Stock: ${stock}</span>`;
    productoSeleccionadoDiv.style.borderColor = '#2563eb';
    cantidadInput.disabled = false;
    motivoTextarea.disabled = false;
    btnGuardar.disabled = false;
}

formAjuste.addEventListener('submit', function(e) {
    const tipo = document.getElementById('tipo').value;
    const cantidad = parseInt(cantidadInput.value);
    if (tipo === 'salida' && cantidad > maxStock) {
        e.preventDefault();
        Swal.fire({ icon: 'warning', title: 'Stock insuficiente', text: `Solo hay ${maxStock} unidades disponibles.`, confirmButtonColor: '#2563EB' });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    btnGuardar.disabled = true;
    motivoTextarea.disabled = true;
    cantidadInput.disabled = true;
});
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>