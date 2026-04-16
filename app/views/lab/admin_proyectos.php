<h1 class="text-center">Gestión de Proyectos</h1>

<a href="<?=base_url?>lab/crear_proyecto" class="btn btn-primary mb-3">
    Crear Proyecto
</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($proy = $proyectos->fetch_object()): ?>
                <tr>
                    <td><?=$proy->id?></td>
                    <td><?=$proy->titulo?></td>
                    <td><?=$proy->estado?></td>
                    <td><?=$proy->fecha?></td>
                    <td>
                        <a href="<?=base_url?>lab/crear_proyecto&id=<?=$proy->id?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?=base_url?>lab/borrar_proyecto&id=<?=$proy->id?>" class="btn btn-danger btn-sm">Borrar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
