<?php
// app/views/store/mensaje/solicitar.php
if (!isset($_SESSION['identity'])) {
    header('Location: ' . base_url . 'storeuser/login');
    exit;
}
?>

<div class="container py-5" style="max-width:700px;">
    
    <!-- Back -->
    <a href="<?= base_url ?>home/servicios" class="btn btn-outline-secondary rounded-pill px-4 mb-4">
        <i class="bi bi-arrow-left me-2"></i>Volver a Servicios
    </a>

    <div class="card border-0 shadow rounded-4 overflow-hidden">
        
        <!-- Header de la card -->
        <div class="card-header border-0 p-4 p-md-5" style="background:linear-gradient(135deg,#0f172a,#1e293b);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow"
                     style="width:56px;height:56px;min-width:56px;">
                    <i class="bi <?= htmlspecialchars($servicio['icono'] ?? 'bi-tools') ?> text-white fs-4"></i>
                </div>
                <div>
                    <p class="text-secondary small mb-1">Solicitud de Servicio</p>
                    <h3 class="fw-bold text-white mb-0"><?= htmlspecialchars($servicio['titulo']) ?></h3>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="card-body p-4 p-md-5 bg-white">
            <form action="<?= base_url ?>storemensaje/enviarSolicitud" method="POST">
    <?= Utils::csrfField(); ?>
                <input type="hidden" name="servicio_id"     value="<?= (int)$servicio['id'] ?>">
                <input type="hidden" name="servicio_titulo" value="<?= htmlspecialchars($servicio['titulo']) ?>">

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted tracking-wider" for="display_servicio_titulo">
                        Servicio solicitado
                    </label>
                    <input type="text" id="display_servicio_titulo" name="display_servicio_titulo" class="form-control bg-light border-0 rounded-3 fw-bold" 
                           value="<?= htmlspecialchars($servicio['titulo']) ?>" readonly>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted" for="display_nombre">Tu nombre</label>
                        <input type="text" id="display_nombre" name="display_nombre" class="form-control bg-light border-0 rounded-3"
                               value="<?= htmlspecialchars($_SESSION['identity']->nombre ?? '') ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted" for="display_email">Tu email</label>
                        <input type="text" id="display_email" name="display_email" class="form-control bg-light border-0 rounded-3"
                               value="<?= htmlspecialchars($_SESSION['identity']->email ?? '') ?>" readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted" for="descripcion">
                        Describe tu pedido <span class="text-danger">*</span>
                    </label>
                    <textarea name="descripcion" id="descripcion" rows="5" required
                              class="form-control bg-light border-0 rounded-3"
                              placeholder="Describe qué necesitas: dimensiones, material, cantidad, uso final, archivo de diseño disponible, fecha límite, etc."></textarea>
                    <div class="form-text">Cuantos más detalles des, más precisa será la cotización.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted" for="detalles_tecnicos">
                        Detalles técnicos <span class="text-muted fw-normal">(opcional)</span>
                    </label>
                    <textarea name="detalles_tecnicos" id="detalles_tecnicos" rows="3"
                              class="form-control bg-light border-0 rounded-3"
                              placeholder="Dimensiones (cm), material preferido, color, acabado, tolerancias, etc."></textarea>
                </div>

                <!-- CTA WhatsApp alternativo -->
                <div class="alert border border-success border-opacity-25 bg-success bg-opacity-10 rounded-3 d-flex align-items-center gap-3 mb-4">
                    <i class="bi bi-whatsapp text-success fs-3 flex-shrink-0"></i>
                    <div>
                        <div class="fw-bold text-success small">¿Prefieres hablar directamente?</div>
<?php
                        $wasap_num = '51925624456';
                        if (isset($empresa_data) && is_array($empresa_data) && !empty($empresa_data['telefono'])) {
                            $wasap_num = preg_replace('/[^0-9]/', '', (string)$empresa_data['telefono']);
                        }
                        $msg_text = 'Hola! Quiero cotizar el servicio: ' . ((isset($servicio['titulo'])) ? $servicio['titulo'] : 'Genérico');
                        $wa_link = "https://wa.me/" . $wasap_num . "?text=" . urlencode($msg_text);
                        ?>
                        <a href="<?= htmlspecialchars($wa_link, ENT_QUOTES, 'UTF-8') ?>"
                           target="_blank" class="text-success small fw-bold text-decoration-none">
                            Escríbenos por WhatsApp →
                        </a>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-bold py-3 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i>Enviar Solicitud
                    </button>
                    <a href="<?= base_url ?>home/servicios" class="btn btn-outline-secondary rounded-pill px-4">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

