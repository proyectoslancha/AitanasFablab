<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4">Reservar Cita en el Laboratorio</h2>
            
            <?php if(isset($_SESSION['cita']) && $_SESSION['cita'] == 'complete'): ?>
                <div class="alert alert-success">¡Cita reservada con éxito! Te contactaremos pronto para confirmar.</div>
            <?php elseif(isset($_SESSION['cita']) && $_SESSION['cita'] == 'failed'): ?>
                <div class="alert alert-danger">Error al reservar la cita. Por favor revisa los datos.</div>
            <?php endif; ?>
            <?php Utils::deleteSession('cita'); ?>

            <div class="card shadow">
                <div class="card-body p-4">
                    <form action="<?=base_url?>lab/save_cita" method="POST">
    <?= Utils::csrfField(); ?>
                        <div class="mb-3">
                            <label for="servicio_id" class="form-label">Servicio Requerido</label>
                            <select name="servicio_id" class="form-select" required>
                                <?php while($serv = $servicios->fetch_object()): ?>
                                    <option value="<?=$serv->id?>"><?=$serv->nombre?> - $<?=$serv->precio?> (<?=$serv->duracion_estimada?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" name="fecha" class="form-control" min="<?=date('Y-m-d')?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="hora" class="form-label">Hora Preferida</label>
                                <input type="time" name="hora" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notas" class="form-label">Notas Adicionales (Detalles del proyecto/archivo)</label>
                            <textarea name="notas" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Solicitar Cita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
