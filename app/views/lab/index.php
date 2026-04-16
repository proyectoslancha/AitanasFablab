<div class="container mt-4">
    <div class="p-5 mb-4 bg-light rounded-3 text-center hero-lab" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?=base_url?>assets/img/lab_hero.jpg'); background-size: cover; color: white;">
        <h1 class="display-4 fw-bold">Laboratorio de Investigación</h1>
        <p class="lead">Prototipado, Impresión 3D y Desarrollo Tecnológico</p>
        <a class="btn btn-primary btn-lg mt-3" href="<?=base_url?>lab/reservar">Reservar Una Cita</a>
    </div>

    <!-- SECCIÓN SERVICIOS -->
    <h2 class="text-center mb-4">Nuestros Servicios</h2>
    <div class="row text-center">
        <?php while($serv = $servicios->fetch_object()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary"><?=$serv->nombre?></h5>
                        <p class="card-text"><?=$serv->descripcion?></p>
                        <h6 class="text-muted">Precio: $<?=$serv->precio?> | Duración: <?=$serv->duracion_estimada?></h6>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <hr class="my-5">

    <!-- SECCIÓN PROYECTOS -->
    <h2 class="text-center mb-4">Proyectos Destacados</h2>
    <div class="row">
        <?php while($proy = $proyectos->fetch_object()): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <?php if($proy->imagen != null): ?>
                        <img src="<?=base_url?>uploads/images/<?=$proy->imagen?>" class="card-img-top" alt="<?=$proy->titulo?>" style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?=base_url?>assets/img/logo/logo.png" class="card-img-top" alt="Sin imagen" style="height: 250px; object-fit: contain; background:#fff;">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?=$proy->titulo?></h5>
                        <p class="card-text"><?=substr($proy->descripcion, 0, 150)?>...</p>
                        <p class="card-text"><small class="text-muted">Publicado el <?=$proy->fecha?></small></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
