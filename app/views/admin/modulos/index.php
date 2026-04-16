<?php
require_once '../app/views/admin/layout/admin_header.php';

// Títulos dinámicos
$titulos = [
    'ecommerce'   => ['Core: E-Commerce', 'bi-shop'],
    'web'         => ['Portal Web Corporativo', 'bi-globe'],
    'operaciones' => ['Plugins Operativos', 'bi-gear-wide-connected']
];
$cat_title = $titulos[$categoria][0] ?? 'Configuración';
$cat_icon  = $titulos[$categoria][1] ?? 'bi-gear';
?>

<div class="container-fluid p-0">
    <div class="row m-0">
        <main class="col-lg-10 ms-sm-auto px-4 py-4 main-content">
            
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
                <div>
                    <h1 class="h2 fw-bold text-primary mb-1"><i class="bi <?= $cat_icon ?> me-2"></i> <?= $cat_title ?></h1>
                    <p class="text-muted mb-0">Activa o desactiva las micro-transacciones y subdivisiones del módulo.</p>
                </div>
            </div>

            <div class="row g-4">
                
                <?php if($categoria == 'ecommerce'): ?>
                <!-- eCommerce Master -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative group">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-primary text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-power fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle border-primary" type="checkbox" role="switch" data-module="module_ecommerce" <?= ($modulos['module_ecommerce'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark">Interruptor Maestro (Global)</h5>
                            <p class="text-muted text-sm mb-0">Controla la vida del e-commerce entero. Si se apaga, todas las subdivisiones inferiores ignorarán su propio estado.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12"><hr class="my-3 text-muted"></div>
                <h5 class="fw-bold text-muted mb-2">Sub-divisiones Frontales</h5>



                <!-- Mensajería -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-info rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-chat-dots fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_eco_mensajeria" <?= ($modulos['module_eco_mensajeria'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Mensajería Directa</h6>
                            <p class="text-muted text-sm mb-0">Permite a los usuarios enviar tickets/mensajes directos a tu bandeja de administrador.</p>
                        </div>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-warning rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-star-fill fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_eco_reviews" <?= ($modulos['module_eco_reviews'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Reseñas y Evaluación</h6>
                            <p class="text-muted text-sm mb-0">Habilitar comentarios y sistema de estrellas en la vista pública de productos.</p>
                        </div>
                    </div>
                </div>

                <!-- Cupones -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-success rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-ticket-perforated fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_eco_cupones" <?= ($modulos['module_eco_cupones'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Cupones de Descuento</h6>
                            <p class="text-muted text-sm mb-0">Activa el motor de promociones y el campo de validación de cupones en el check-out.</p>
                        </div>
                    </div>
                </div>

                <!-- Reportes -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-primary rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-bar-chart-line fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_eco_reportes" <?= ($modulos['module_eco_reportes'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Reportes de Venta</h6>
                            <p class="text-muted text-sm mb-0">Acceso a gráficas financieras, análisis de stock y exportaciones de negocio.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($categoria == 'web'): ?>
                <!-- WebCMS Master -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-info text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-power fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle border-info" type="checkbox" role="switch" data-module="module_webcms" <?= ($modulos['module_webcms'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark">Interruptor Maestro (Global)</h5>
                            <p class="text-muted text-sm mb-0">Apagar todo el enrutador corporativo y blogs a la vez.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12"><hr class="my-3 text-muted"></div>
                
                <!-- Galería -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-primary rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-images fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_web_galeria" <?= ($modulos['module_web_galeria'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Galería Integrada</h6>
                            <p class="text-muted text-sm mb-0">Activar o desactivar las vitrinas de imágenes públicas de la empresa.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-secondary rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-question-circle fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_web_faq" <?= ($modulos['module_web_faq'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Preguntas Frecuentes (FAQ)</h6>
                            <p class="text-muted text-sm mb-0">Ocultar el panel de respuestas automáticas públicas.</p>
                        </div>
                    </div>
                </div>

                <!-- Blog -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-success rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-journal-text fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_web_blog" <?= ($modulos['module_web_blog'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Blog / Noticias</h6>
                            <p class="text-muted text-sm mb-0">Gestión de artículos y novedades corporativas en el portal web.</p>
                        </div>
                    </div>
                </div>

                <!-- Proyectos -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-danger rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-briefcase fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_web_proyectos" <?= ($modulos['module_web_proyectos'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Portafolio / Proyectos</h6>
                            <p class="text-muted text-sm mb-0">Vitrinas de proyectos realizados por el FabLab para clientes externos.</p>
                        </div>
                    </div>
                </div>




                <?php endif; ?>

                <?php if($categoria == 'operaciones'): ?>
                <!-- Mermas -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-warning text-dark rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-arrow-left-right fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_merma" <?= ($modulos['module_merma'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Control de Mermas</h6>
                            <p class="text-muted text-sm mb-0">Dar de baja inventario por daños.</p>
                        </div>
                    </div>
                </div>

                <!-- Etiquetas -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-dark text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-upc-scan fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_etiquetas" <?= ($modulos['module_etiquetas'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Códigos de Barra (Print API)</h6>
                            <p class="text-muted text-sm mb-0">Impresión masiva de etiquetas PDF para el almacén físico.</p>
                        </div>
                    </div>
                </div>

                <!-- Compras -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-success text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-truck fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_compras" <?= ($modulos['module_compras'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Gestión de Compras B2B</h6>
                            <p class="text-muted text-sm mb-0">Registro de proveedores e ingresos de stock de almacén central.</p>
                        </div>
                    </div>
                </div>

                <!-- Proveedores -->
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 position-relative">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light text-dark rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-people-fill fs-4"></i>
                                </div>
                                <div class="form-check form-switch fs-3">
                                    <input class="form-check-input module-toggle" type="checkbox" role="switch" data-module="module_ope_proveedores" <?= ($modulos['module_ope_proveedores'] ?? true) ? 'checked' : '' ?>>
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark">Directorio de Proveedores</h6>
                            <p class="text-muted text-sm mb-0">Base de datos de contactos externos y partners de suministro.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
            
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggles = document.querySelectorAll('.module-toggle');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const moduleName = this.getAttribute('data-module');
            const state = this.checked ? '1' : '0';
            const originalState = !this.checked;
            
            this.disabled = true;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            
            fetch('<?= BASE_URL ?>/modulos/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `modulo=${moduleName}&estado=${state}&csrf_token=${encodeURIComponent(csrfToken)}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.status !== 'success') {
                    alert('Error técnico al guardar estado.');
                    this.checked = originalState; // revert
                }
            })
            .catch(error => {
                alert('Error de conexión.');
                this.checked = originalState; // revert
            })
            .finally(() => {
                this.disabled = false;
                
                const toast = document.createElement('div');
                toast.className = 'position-fixed bottom-0 end-0 p-3';
                toast.style.zIndex = '1100';
                toast.innerHTML = `
                  <div class="toast show align-items-center text-white bg-success border-0 shadow" role="alert">
                    <div class="d-flex">
                      <div class="toast-body fw-bold">
                        <i class="bi bi-check-circle me-2"></i> Cambios en micro-módulo guardados con éxito.
                      </div>
                      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                  </div>
                `;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 4000);
            });
        });
    });
});
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
