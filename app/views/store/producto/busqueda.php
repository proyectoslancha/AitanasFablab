<?php if(isset($busqueda)): ?>
    <h1 class="text-center mb-5">Resultados de: "<?= htmlspecialchars($busqueda) ?>"</h1>
<?php else: ?>
    <h1 class="text-center mb-5">Resultados de búsqueda</h1>
<?php endif; ?>

<?php if($productos->num_rows == 0): ?>
    <div class="row justify-content-center my-5">
        <div class="col-md-8 text-center">
            <div class="p-5 bg-light rounded-3 shadow-sm">
                <i class="bi bi-search display-1 text-muted mb-4"></i>
                <h2 class="mb-3">No encontramos resultados</h2>
                <p class="lead text-muted mb-4">No hay productos que coincidan con "<strong><?= htmlspecialchars($busqueda) ?></strong>".</p>
                
                <p>Intenta con otras palabras clave o revisa nuestro catálogo completo.</p>
                <div class="mt-4">
                    <a href="<?=base_url?>" class="btn btn-primary btn-lg px-4"><i class="bi bi-shop"></i> Ir a la Tienda</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>

    <div class="row">
        <?php while($pro = $productos->fetch_object()): ?>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm product-card <?=$pro->stock == 0 ? 'opacity-75' : ''?>">
                    
                    <img src="<?=Utils::showImage($pro->imagen)?>" class="card-img-top p-3" alt="<?=$pro->nombre?>">
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?=$pro->nombre?></h5>
                        <p class="card-text text-muted"><?=Utils::formatPrice($pro->precio)?></p>
                        
                        <?php if($pro->stock > 0): ?>
                            <p class="text-success" style="font-size: 0.9rem;">
                                <i class="bi bi-box-seam"></i> Stock: <?=$pro->stock?>
                            </p>
                            <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="btn btn-primary mt-auto w-100">
                                <i class="bi bi-cart-plus"></i> Comprar
                            </a>
                        <?php else: ?>
                            <button class="btn btn-danger mt-auto w-100" disabled>
                                <i class="bi bi-x-circle"></i> AGOTADO
                            </button>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>

        <?php endwhile; ?>
    </div>

<?php endif; ?>
