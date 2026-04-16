<h1 class="text-center">Gestión de Citas - Laboratorio</h1>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Servicio</th>
                <th>Fecha/Hora</th>
                <th>Estado</th>
                <th>Notas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($cita = $citas->fetch_object()): ?>
                <tr>
                    <td><?=$cita->id?></td>
                    <td>
                        <?=$cita->usuario?><br>
                        <small class="text-muted"><?=$cita->email?></small>
                    </td>
                    <td><?=$cita->servicio?></td>
                    <td><?=$cita->fecha_hora?></td>
                    <td>
                        <span class="badge bg-<?= $cita->estado == 'confirmada' ? 'success' : ($cita->estado == 'pendiente' ? 'warning' : 'danger') ?>">
                            <?=$cita->estado?>
                        </span>
                    </td>
                    <td><small><?=$cita->notas?></small></td>
                    <td>
                        <form action="<?=base_url?>lab/estado_cita" method="POST" class="d-inline">
    <?= Utils::csrfField(); ?>
                            <input type="hidden" name="cita_id" value="<?=$cita->id?>">
                            
                            <?php if($cita->estado == 'pendiente'): ?>
                                <button type="submit" name="estado" value="confirmada" class="btn btn-success btn-sm">Confirmar</button>
                                <button type="submit" name="estado" value="cancelada" class="btn btn-danger btn-sm">Cancelar</button>
                            <?php elseif($cita->estado == 'confirmada'): ?>
                                <button type="submit" name="estado" value="completada" class="btn btn-primary btn-sm">Completar</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
