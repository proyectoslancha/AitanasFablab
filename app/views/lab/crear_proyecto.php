<?php if(isset($proyecto) && is_object($proyecto)): ?>
    <h1>Editar Proyecto: <?=$proyecto->titulo?></h1>
    <?php $url_action = base_url."lab/save_proyecto&id=".$proyecto->id; ?>
<?php else: ?>
    <h1>Crear Nuevo Proyecto</h1>
    <?php $url_action = base_url."lab/save_proyecto"; ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="<?=$url_action?>" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>
            
            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="<?=isset($proyecto) && is_object($proyecto) ? $proyecto->titulo : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="5" required><?=isset($proyecto) && is_object($proyecto) ? $proyecto->descripcion : ''; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activo" <?=isset($proyecto) && is_object($proyecto) && $proyecto->estado == 'activo' ? 'selected' : ''; ?>>Activo</option>
                    <option value="borrador" <?=isset($proyecto) && is_object($proyecto) && $proyecto->estado == 'borrador' ? 'selected' : ''; ?>>Borrador</option>
                    <option value="finalizado" <?=isset($proyecto) && is_object($proyecto) && $proyecto->estado == 'finalizado' ? 'selected' : ''; ?>>Finalizado</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <?php if(isset($proyecto) && is_object($proyecto) && !empty($proyecto->imagen)): ?>
                    <img src="<?=base_url?>uploads/images/<?=$proyecto->imagen?>" class="d-block mb-2" width="100">
                <?php endif; ?>
                <input type="file" name="imagen" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
</div>
