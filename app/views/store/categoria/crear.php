<h1 class="mb-4 text-center text-uppercase fw-bold text-primary" style="letter-spacing: 2px;">
    <?= isset($edit) && isset($cat) && is_object($cat) ? 'Editar Categoría' : 'Crear Nueva Categoría'; ?>
</h1>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-5">
                <form action="<?=base_url?>categoria/save" method="POST">
    <?= Utils::csrfField(); ?>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted text-uppercase small">Nombre de la categoría</label>
                        <input type="text" name="nombre" class="form-control form-control-lg" 
                               value="<?= isset($cat) && is_object($cat) ? $cat->nombre : ''; ?>" 
                               placeholder="Ej: Pantalones, Accesorios..." required autofocus>
                    </div>

                    <?php if(isset($cat) && is_object($cat)): ?>
                        <input type="hidden" name="id" value="<?=$cat->id?>">
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="<?=base_url?>categoria/index" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-2"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i> <?= isset($edit) ? 'Actualizar' : 'Guardar'; ?>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
