<div class="container pt-4 pb-5">
    <div class="favorite-view">
        <!-- Header Section -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 pb-4 border-bottom">
            <div>
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?=base_url?>" class="text-decoration-none text-muted" style="font-size: 0.85rem;">Inicio</a></li>
                        <li class="breadcrumb-item active text-danger fw-bold" style="font-size: 0.85rem;" aria-current="page">Favoritos</li>
                    </ol>
                </nav>
                <h2 class="display-6 fw-bolder text-dark m-0 d-flex align-items-center">
                    <i class="bi bi-heart-fill text-danger me-3" style="font-size: 2rem;"></i> 
                    Mis Favoritos
                </h2>
                <p class="text-muted mt-2 mb-0">Administra los productos que has guardado para después.</p>
            </div>
            <?php if(isset($favoritos) && $favoritos->num_rows > 0): ?>
                <div class="mt-4 mt-md-0">
                    <div class="bg-white border rounded-pill px-4 py-2 shadow-sm d-inline-flex align-items-center">
                        <span class="badge bg-danger rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 0.75rem;">
                            <?= $favoritos->num_rows ?>
                        </span>
                        <span class="text-muted fw-bold small text-uppercase tracking-wider">Productos</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if(isset($favoritos) && $favoritos->num_rows > 0): ?>
            <div class="row g-4 g-lg-5">
                <?php while($pro = $favoritos->fetch_object()): ?>
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="fav-item-card h-100 bg-white border-0 rounded-4 overflow-hidden position-relative transition-all shadow-sm">
                            
                            <!-- Remove Toggle -->
                            <a href="<?=base_url?>storefavorite/add?id=<?=$pro->id?>" class="btn-remove-fav shadow-sm" title="Quitar de favoritos">
                                <i class="bi bi-heart-fill"></i>
                            </a>

                            <!-- Product Image -->
                            <div class="p-4 bg-light text-center position-relative overflow-hidden" style="height: 220px; border-radius: 1.5rem;">
                                <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="d-block h-100 transition-all hover-zoom">
                                    <img src="<?=Utils::showImage($pro->imagen)?>" class="img-fluid h-100 mix-blend-multiply" alt="<?=$pro->nombre?>" style="object-fit: contain;">
                                </a>
                            </div>

                            <!-- Product Info -->
                            <div class="p-3 pt-4 d-flex flex-column h-100">
                                <h5 class="product-title fw-bold text-dark mb-2 text-truncate-2" style="font-size: 1.05rem; line-height: 1.4;">
                                    <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="text-decoration-none text-dark hover-danger transition-colors">
                                        <?= $pro->nombre ?>
                                    </a>
                                </h5>
                                
                                <div class="mt-auto">
                                    <div class="product-price fw-bolder text-danger fs-4 mb-3">
                                        <?= Utils::formatPrice($pro->precio) ?>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <a href="<?=base_url?>storeproduct/ver?id=<?=$pro->id?>" class="btn btn-outline-dark rounded-pill fw-bold py-2 transition-all hover-bg-dark">
                                            Detalles <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- Clean Empty State -->
            <div class="text-center py-5 my-5">
                <div class="empty-fav-circle mb-4 mx-auto shadow-sm">
                    <i class="bi bi-heart text-muted opacity-25"></i>
                </div>
                <h3 class="fw-bolder text-dark mb-2">Tu lista está vacía</h3>
                <p class="text-muted mb-5 mx-auto" style="max-width: 350px;">Explora nuestra tienda y guarda los productos que más te gustan presionando el corazón.</p>
                <a href="<?=base_url?>storeproduct/index" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm transition-all hover-transform-y">
                    Explorar Catálogo <i class="bi bi-shop ms-2"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .favorite-view {
        animation: fadeInSlide 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fav-item-card {
        transition: all 0.3s ease;
        border: 1px solid transparent !important;
    }

    .fav-item-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important;
        border-color: #f8fafc !important;
    }

    .hover-zoom:hover img {
        transform: scale(1.1);
    }

    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .btn-remove-fav {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 5;
        background: white;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .btn-remove-fav:hover {
        background: #ef4444;
        color: white;
        transform: scale(1.1) rotate(15deg);
    }

    .empty-fav-circle {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        border: 1px solid #f1f5f9;
        position: relative;
    }
    
    .empty-fav-circle::after {
        content: '';
        position: absolute;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 2px dashed #e2e8f0;
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .hover-bg-dark:hover {
        background-color: #000 !important;
        color: #fff !important;
        border-color: #000 !important;
    }

    .hover-danger:hover {
        color: #ef4444 !important;
    }

    .hover-transform-y:hover {
        transform: translateY(-4px);
    }

    @media (max-width: 576px) {
        .product-title { font-size: 0.95rem !important; }
        .product-price { font-size: 1.15rem !important; }
        .display-6 { font-size: 1.75rem; }
    }
</style>
