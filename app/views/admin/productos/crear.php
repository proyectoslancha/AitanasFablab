<?php 
$page_title = "Nuevo Producto - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex align-items-center gap-3">
    <a href="<?= BASE_URL ?>/producto/index" class="btn btn-light border rounded-3 btn-action">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2><i class="bi bi-bag-plus text-primary me-2"></i>Registrar Nuevo Producto</h2>
        <p>Completa la información del artículo y las variantes de inventario.</p>
    </div>
</div>

<form action="<?= BASE_URL ?>/producto/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
<div class="row g-4">

    <!-- MAIN COLUMN -->
    <div class="col-lg-8">

        <!-- Basic Info Card -->
        <div class="admin-card card mb-4">
            <div class="card-header-bar"><i class="bi bi-info-circle"></i> Datos Básicos</div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="admin-form-label">Nombre del Producto <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control admin-form-control" required placeholder="Ej: Polo Algodón Estampado">
                    </div>
                    <div class="col-md-5">
                        <label class="admin-form-label">Código Base (Modelo)</label>
                        <input type="text" name="codigo" class="form-control admin-form-control" placeholder="Ej: MOD-001">
                    </div>
                    <div class="col-md-6">
                        <label class="admin-form-label">Categoría</label>
                        <select name="categoria" class="form-select admin-form-control">
                            <?php while($cat = $categorias->fetch_object()): ?>
                                <option value="<?= $cat->id ?>"><?= $cat->nombre ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="admin-form-label">¿Es Oferta?</label>
                        <select name="oferta" class="form-select admin-form-control">
                            <option value="NO">No</option>
                            <option value="SI">Sí — En Oferta</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end pb-1">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="destacado_web" id="destacado_web" style="width:2.5rem;height:1.3rem;">
                            <label class="form-check-label fw-semibold small" for="destacado_web">Destacar en web</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="admin-form-label">Descripción Corta</label>
                        <input type="text" name="descripcion" class="form-control admin-form-control" placeholder="Descripción breve del producto...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Card -->
        <div class="admin-card card mb-4">
            <div class="card-header-bar"><i class="bi bi-tag"></i> Precios</div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="admin-form-label">Precio de Costo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 fw-bold text-muted" style="border-radius:10px 0 0 10px;">S/</span>
                            <input type="number" step="0.01" name="precio_compra" class="form-control admin-form-control" style="border-radius:0 10px 10px 0;" placeholder="0.00">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="admin-form-label">Precio de Venta <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white border-0 fw-bold" style="border-radius:10px 0 0 10px;">S/</span>
                            <input type="number" step="0.01" name="precio_venta" class="form-control admin-form-control fw-bold" style="border-radius:0 10px 10px 0;" required placeholder="0.00">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variantes Card -->
        <div class="admin-card card">
            <div class="card-header-bar d-flex justify-content-between align-items-center">
                <span><i class="bi bi-layers"></i> Variantes de Inventario</span>
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" onclick="agregarVariante()">
                    <i class="bi bi-plus-lg me-1"></i>Agregar
                </button>
            </div>
            <div class="p-4">
                <div class="table-responsive">
                    <table class="table admin-table mb-0" id="tablaVariantes">
                        <thead>
                            <tr>
                                <th>Medida / Talla</th>
                                <th>Color</th>
                                <th>Stock Inicial <span class="text-danger">*</span></th>
                                <th>Cód. Barras</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="talla[]" class="form-control admin-form-control py-2" placeholder="Ej: M / 10cm"></td>
                                <td><input type="text" name="color[]" class="form-control admin-form-control py-2" placeholder="Ej: Negro"></td>
                                <td><input type="number" name="stock[]" class="form-control admin-form-control py-2" required value="0" min="0"></td>
                                <td><input type="text" name="codigo_var[]" class="form-control admin-form-control py-2" placeholder="Auto"></td>
                                <td><button type="button" class="btn btn-light border btn-action" disabled><i class="bi bi-trash text-muted"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- SIDE COLUMN: Image -->
    <div class="col-lg-4">
        <div class="admin-card card">
            <div class="card-header-bar"><i class="bi bi-image"></i> Imagen del Producto</div>
            <div class="p-4">
                <!-- Preview box -->
                <div class="img-preview-box mb-3" id="previewBox">
                    <div class="img-preview-placeholder">
                        <i class="bi bi-image"></i>
                        <small>Vista previa aparecerá aquí</small>
                    </div>
                </div>
                <!-- Upload zone -->
                <div class="img-upload-zone">
                    <input type="file" name="imagen" accept="image/*" onchange="adminImgPreview(this, 'previewBox')">
                    <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block">Seleccionar imagen</span>
                    <small class="text-muted">JPG, PNG, WebP — Max 2MB<br>Recomendado: 800×800px</small>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Footer actions -->
<div class="d-flex gap-3 mt-4 pt-2 border-top">
    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 py-3 shadow-sm">
        <i class="bi bi-save me-2"></i>Guardar Producto
    </button>
    <a href="<?= BASE_URL ?>/producto/index" class="btn btn-light rounded-pill fw-bold px-4 py-3">Cancelar</a>
</div>
</form>

<script>
function agregarVariante() {
    const tbody = document.querySelector('#tablaVariantes tbody');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td><input type="text" name="talla[]" class="form-control admin-form-control py-2" placeholder="Ej: L"></td>
        <td><input type="text" name="color[]" class="form-control admin-form-control py-2" placeholder="Ej: Azul"></td>
        <td><input type="number" name="stock[]" class="form-control admin-form-control py-2" required value="0" min="0"></td>
        <td><input type="text" name="codigo_var[]" class="form-control admin-form-control py-2" placeholder="Auto"></td>
        <td><button type="button" class="btn btn-light border btn-action" onclick="this.closest('tr').remove()"><i class="bi bi-trash text-danger"></i></button></td>`;
    tbody.appendChild(row);
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>