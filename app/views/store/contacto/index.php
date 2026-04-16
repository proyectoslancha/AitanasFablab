<?php
    // Load company info
    $cfg = new StoreConfig();
    $empresa = $cfg->getAll();

    // Extract company contact info
    $direccion = !empty($empresa->direccion) ? $empresa->direccion : 'Jr. Putumayo 625, Tarapoto, San Martín, Perú';
    $email_empresa = !empty($empresa->email) ? $empresa->email : 'mangelesve@aitanasfablab.org';
    $telefono_empresa = !empty($empresa->telefono) ? $empresa->telefono : '+51 925 624 456';
    $wa_number = preg_replace('/[^0-9]/', '', !empty($empresa->whatsapp_numero) ? $empresa->whatsapp_numero : ($telefono_empresa ?: '51925624456'));
    $horario_semana  = $empresa->horario_semana  ?? '9:00 – 18:00';
    $horario_sabado  = $empresa->horario_sabado  ?? '9:00 – 13:00';

    // Load FAQs
    $faqModel = new WebFaq();
    $faqs_result = $faqModel->getActivos();
    $faqs = [];
    if($faqs_result) while($f = $faqs_result->fetch_object()) $faqs[] = $f;
?>

<?php if(isset($_SESSION['contacto']) && $_SESSION['contacto'] == 'complete'): ?>
    <div class="container pt-4" style="max-width:1100px;">
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill fs-4 text-success"></i>
            <div><strong>¡Mensaje enviado correctamente!</strong> Te responderemos a la brevedad posible.</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php elseif(isset($_SESSION['contacto']) && $_SESSION['contacto'] == 'failed'): ?>
    <div class="container pt-4" style="max-width:1100px;">
        <div class="alert alert-danger alert-dismissible rounded-4 border-0 fade show d-flex align-items-center gap-3">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
            <div>Hubo un error al enviar el mensaje. Por favor inténtalo de nuevo.</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>
<?php Utils::deleteSession('contacto'); ?>

<!-- Hero Banner -->
<section style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #0d3b6e 100%); padding: 32px 0 28px;">
    <div class="container text-center text-white" style="max-width:700px;">
        <span class="badge fw-semibold px-3 py-2 rounded-pill mb-4" style="font-size:.85rem; background: rgba(255,255,255,.12); color: #93c5fd; border: 1px solid rgba(147,197,253,.4);">
            <i class="bi bi-chat-heart me-1"></i> Centro de Atención B2B
        </span>
        <h1 class="display-5 fw-bold mb-3 text-white" style="letter-spacing:-1px; text-shadow: 0 2px 12px rgba(0,0,0,.4);">¿Cómo podemos ayudarte?</h1>
        <p class="lead mb-0" style="font-size:1.05rem; max-width:500px; margin:0 auto; color: rgba(255,255,255,.88);">
            Escríbenos sobre tu proyecto o cotización. Respondemos en menos de 24 horas hábiles.
        </p>
    </div>
</section>

<!-- Main Contact Section -->
<div class="container py-5 pb-5 mb-4" style="max-width: 1100px; margin-top: -28px;">
    <div class="row g-4 align-items-start">

        <!-- Left: Info Cards -->
        <div class="col-lg-4">

            <!-- Quick contact cards -->
            <div class="d-flex flex-column gap-3 mb-4">
                <a href="tel:<?= htmlspecialchars($wa_number) ?>" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none d-flex flex-row align-items-center gap-3 hover-card transition-all">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;">
                        <i class="bi bi-telephone-fill fs-4"></i>
                    </div>
                    <div>
                        <p class="fw-bold text-dark mb-0" style="font-size:.95rem;">Llámanos</p>
                        <p class="text-muted mb-0" style="font-size:.9rem;"><?= htmlspecialchars($telefono_empresa) ?></p>
                    </div>
                    <i class="bi bi-arrow-right text-muted ms-auto"></i>
                </a>

                <a href="mailto:<?= htmlspecialchars($email_empresa) ?>" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none d-flex flex-row align-items-center gap-3 hover-card transition-all">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;">
                        <i class="bi bi-envelope-fill fs-4"></i>
                    </div>
                    <div>
                        <p class="fw-bold text-dark mb-0" style="font-size:.95rem;">Email</p>
                        <p class="text-muted mb-0" style="font-size:.85rem; word-break:break-word;"><?= htmlspecialchars($email_empresa) ?></p>
                    </div>
                    <i class="bi bi-arrow-right text-muted ms-auto"></i>
                </a>

                <a href="https://wa.me/<?= $wa_number ?>?text=Hola%20Aitanas%20Fab%20Lab%2C%20tengo%20una%20consulta" target="_blank" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none d-flex flex-row align-items-center gap-3 hover-card transition-all">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;">
                        <i class="bi bi-whatsapp fs-4"></i>
                    </div>
                    <div>
                        <p class="fw-bold text-dark mb-0" style="font-size:.95rem;">WhatsApp B2B</p>
                        <p class="text-muted mb-0" style="font-size:.9rem;">Respuesta rápida garantizada</p>
                    </div>
                    <i class="bi bi-arrow-right text-muted ms-auto"></i>
                </a>

                <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-start gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <p class="fw-bold text-dark mb-0" style="font-size:.95rem;">Dirección</p>
                        <p class="text-muted mb-0" style="font-size:.85rem;"><?= htmlspecialchars($direccion) ?></p>
                    </div>
                </div>
            </div>

            <!-- Horario -->
            <div class="card border-0 bg-light rounded-4 p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock me-2 text-primary"></i>Horario de atención</h6>
                <div class="d-flex justify-content-between small py-2 border-bottom">
                    <span class="text-muted">Lun – Vie</span><span class="fw-semibold text-dark"><?= htmlspecialchars($horario_semana) ?></span>
                </div>
                <div class="d-flex justify-content-between small py-2 border-bottom">
                    <span class="text-muted">Sábados</span><span class="fw-semibold text-dark"><?= htmlspecialchars($horario_sabado) ?></span>
                </div>
                <div class="d-flex justify-content-between small pt-2">
                    <span class="text-muted">Domingos</span><span class="text-secondary">Cerrado</span>
                </div>
            </div>
        </div>

        <!-- Right: Contact Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header border-0 p-5 pb-4" style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                    <h3 class="fw-bold text-white mb-1">Envíanos un mensaje</h3>
                    <p class="text-white text-opacity-60 mb-0 small">Completa el formulario y te contactaremos lo antes posible.</p>
                </div>
                <div class="card-body p-5 bg-white">
                    <form action="<?=base_url?>storecontact/enviar" method="POST">
    <?= Utils::csrfField(); ?>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-dark small text-uppercase tracking-wide" for="contact_nombre">Nombre completo</label>
                                <input type="text" id="contact_nombre" name="nombre" class="form-control bg-light border-0 rounded-3 py-3" required placeholder="Tu nombre y apellido"
                                       value="<?= isset($_SESSION['identity']) ? htmlspecialchars($_SESSION['identity']->nombre . ' ' . ($_SESSION['identity']->apellidos ?? '')) : '' ?>">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-dark small text-uppercase" for="contact_email">Correo electrónico</label>
                                <input type="email" id="contact_email" name="email" class="form-control bg-light border-0 rounded-3 py-3" required placeholder="correo@empresa.com"
                                       value="<?= isset($_SESSION['identity']) ? htmlspecialchars($_SESSION['identity']->email) : '' ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small text-uppercase" for="contact_asunto">¿Sobre qué nos escribes?</label>
                            <select id="contact_asunto" name="asunto" class="form-select bg-light border-0 rounded-3 py-3">
                                <option value="Consulta General">💬 Consulta General</option>
                                <option value="Cotización de Servicio">🔧 Cotización de Servicio</option>
                                <option value="Proyecto B2B">🏭 Proyecto B2B / Manufactura</option>
                                <option value="Problema con mi pedido">📦 Problema con mi pedido</option>
                                <option value="Sugerencia">💡 Sugerencia</option>
                                <option value="Reclamo">⚠️ Reclamo</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark small text-uppercase" for="contact_mensaje">Mensaje <span class="text-danger">*</span></label>
                            <textarea id="contact_mensaje" name="mensaje" class="form-control bg-light border-0 rounded-3" rows="5" required placeholder="Describe tu consulta, proyecto o pedido con el mayor detalle posible..."></textarea>
                            <div class="form-text text-muted small">Cuanta más información nos des, mejor podremos ayudarte.</div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 py-3 shadow-sm flex-grow-1 flex-sm-grow-0">
                                <i class="bi bi-send-fill me-2"></i>Enviar Mensaje
                            </button>
                            <a href="https://wa.me/<?= $wa_number ?>?text=Hola%20Aitanas%20Fab%20Lab%2C%20quiero%20cotizar%20un%20servicio" target="_blank"
                               class="btn btn-outline-success rounded-pill fw-bold px-4 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-whatsapp"></i>O escríbenos por WhatsApp
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card { transition: transform .18s ease, box-shadow .18s ease; background: white; }
.hover-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1) !important; }
</style>

<?php if(!empty($faqs)): ?>
<!-- FAQ Section -->
<div class="container pb-5 mb-4" style="max-width: 900px;">
    <div class="text-center mb-5">
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold small mb-3 d-inline-block">
            <i class="bi bi-patch-question me-1"></i> Preguntas Frecuentes
        </span>
        <h2 class="fw-bold text-dark mb-2" style="letter-spacing:-0.5px;">Resolvemos tus dudas</h2>
        <p class="text-muted">Si no encuentras lo que buscas, escríbenos directamente.</p>
    </div>

    <div class="accordion accordion-flush rounded-4 overflow-hidden shadow-sm border border-light" id="faqAccordion">
        <?php foreach($faqs as $i => $f): ?>
        <div class="accordion-item border-0 border-bottom <?= $i === count($faqs)-1 ? 'border-bottom-0' : '' ?> bg-white">
            <h2 class="accordion-header">
                <button class="accordion-button <?= $i !== 0 ? 'collapsed' : '' ?> fw-semibold py-4 bg-white" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq<?= $f->id ?>">
                    <i class="bi bi-question-circle text-primary me-3 flex-shrink-0 fs-5"></i>
                    <?= htmlspecialchars($f->pregunta) ?>
                </button>
            </h2>
            <div id="faq<?= $f->id ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted lh-lg ps-5">
                    <?= nl2br(htmlspecialchars($f->respuesta)) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <p class="text-center text-muted small mt-4">
        ¿Tienes otras preguntas? <a href="#contact_nombre" class="text-primary fw-semibold text-decoration-none">Escríbenos abajo ↑</a>
    </p>
</div>
<?php endif; ?>