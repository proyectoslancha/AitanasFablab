<?php 
$page_title = "Editar Producto - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>

<div class="admin-page-header d-flex align-items-center gap-3">
    <a href="<?= BASE_URL ?>/producto/index" class="btn btn-light border rounded-3 btn-action">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2><i class="bi bi-pencil-square text-warning me-2"></i>Editar Producto</h2>
        <p>Editando: <strong><?= htmlspecialchars($p['nombre']) ?></strong></p>
    </div>
</div>

<form action="<?= BASE_URL ?>/producto/actualizar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
<input type="hidden" name="id" value="<?= $p['id'] ?>">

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
                        <input type="text" name="nombre" class="form-control admin-form-control" required value="<?= htmlspecialchars($p['nombre']) ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="admin-form-label">Código Base</label>
                        <input type="text" name="codigo" class="form-control admin-form-control" value="<?= htmlspecialchars($p['codigo_barras_base'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="admin-form-label">Categoría</label>
                        <select name="categoria" class="form-select admin-form-control">
                            <?php while($cat = $categorias->fetch_object()): ?>
                                <option value="<?= $cat->id ?>" <?= $p['categoria_id'] == $cat->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->nombre) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="admin-form-label">¿Es Oferta?</label>
                        <select name="oferta" class="form-select admin-form-control">
                            <option value="NO" <?= ($p['oferta'] ?? 'NO') == 'NO' ? 'selected' : '' ?>>No</option>
                            <option value="SI" <?= ($p['oferta'] ?? 'NO') == 'SI' ? 'selected' : '' ?>>Sí — En Oferta</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end pb-1">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="destacado_web" id="destacado_web" 
                                   style="width:2.5rem;height:1.3rem;" <?= ($p['destacado_web'] ?? 0) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold small" for="destacado_web">Destacar en web</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="admin-form-label">Descripción</label>
                        <input type="text" name="descripcion" class="form-control admin-form-control" value="<?= htmlspecialchars($p['descripcion'] ?? '') ?>">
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
                            <input type="number" step="0.01" name="precio_compra" class="form-control admin-form-control" style="border-radius:0 10px 10px 0;" value="<?= $p['precio_compra'] ?>">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="admin-form-label">Precio de Venta <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white border-0 fw-bold" style="border-radius:10px 0 0 10px;">S/</span>
                            <input type="number" step="0.01" name="precio_venta" class="form-control admin-form-control fw-bold" style="border-radius:0 10px 10px 0;" required value="<?= $p['precio_venta'] ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variantes Card -->
        <div class="admin-card card">
            <div class="card-header-bar">
                <i class="bi bi-layers"></i> Inventario de Variantes
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill ms-2">Edición Rápida</span>
            </div>
            <div class="p-4">
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Variante (Medida / Color)</th>
                                <th>Stock Actual</th>
                                <th>Código de Barras</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($variantes)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Este producto no tiene variantes registradas.</td></tr>
                            <?php else: foreach($variantes as $v): ?>
                            <tr>
                                <td>
                                    <input type="hidden" name="var_id[]" value="<?= $v['id'] ?>">
                                    <span class="badge bg-light text-dark border rounded-pill me-2"><?= htmlspecialchars($v['talla']) ?></span>
                                    <span class="text-muted small"><?= htmlspecialchars($v['color']) ?></span>
                                </td>
                                <td>
                                    <input type="number" name="var_stock[]" class="form-control admin-form-control py-2 fw-bold text-center" 
                                           value="<?= $v['stock'] ?>" min="0" required style="max-width:100px;">
                                </td>
                                <td>
                                    <input type="text" name="var_codigo[]" class="form-control admin-form-control py-2 font-monospace" 
                                           value="<?= htmlspecialchars($v['codigo_barras_variante'] ?? '') ?>" placeholder="Auto...">
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>Para agregar nuevas variantes, usa el módulo de Compras.
                </p>
            </div>
        </div>
    </div>

    <!-- SIDE COLUMN: Image -->
    <div class="col-lg-4">
        <div class="admin-card card">
            <div class="card-header-bar"><i class="bi bi-image"></i> Imagen del Producto</div>
            <div class="p-4">
                <!-- Preview box with existing image -->
                <div class="img-preview-box mb-3" id="previewBox">
                    <?php if(!empty($p['imagen'])): 
                        $imgSrc = strpos($p['imagen'],'http') === 0 ? $p['imagen'] : BASE_URL.'/assets/img/productos/'.$p['imagen'];
                    ?>
                        <img src="<?= htmlspecialchars($imgSrc) ?>" style="width:100%;height:180px;object-fit:cover;border-radius:10px;" alt="Imagen actual">
                    <?php else: ?>
                        <div class="img-preview-placeholder">
                            <i class="bi bi-image"></i>
                            <small>Sin imagen actual</small>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Upload zone -->
                <div class="img-upload-zone">
                    <input type="file" name="imagen" accept="image/*" onchange="adminImgPreview(this, 'previewBox')">
                    <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block">Reemplazar imagen</span>
                    <small class="text-muted">JPG, PNG, WebP — Max 2MB<br>Dejar vacío para mantener la actual</small>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Footer actions -->
<div class="d-flex gap-3 mt-4 pt-2 border-top">
    <button type="submit" class="btn btn-warning rounded-pill fw-bold px-5 py-3 shadow-sm text-dark">
        <i class="bi bi-save me-2"></i>Guardar Cambios
    </button>
    <a href="<?= BASE_URL ?>/producto/index" class="btn btn-light rounded-pill fw-bold px-4 py-3">Cancelar</a>
</div>
</form>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>