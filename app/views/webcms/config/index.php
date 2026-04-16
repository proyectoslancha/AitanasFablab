<?php $page_title = "Configuración del Sitio Web"; require_once '../app/views/admin/layout/admin_header.php'; ?>
<?php 
    // Seguridad ante nulos para evitar advertencias en PHP 8.1+
    $config = $config ?? new stdClass();
    $empresa = $empresa ?? new stdClass();
?>

<?php if(isset($msg) && $msg === 'saved'): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Configuración guardada', showConfirmButton:false, timer:3000 });
    });
</script>
<?php elseif(isset($msg) && $msg === 'logo_deleted'): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Logo eliminado', showConfirmButton:false, timer:3000 });
    });
</script>
<?php endif; ?>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-gear-wide-connected text-primary me-2"></i>Configuración del Sitio</h2>
        <p>Gestiona la identidad de marca, datos de contacto, redes sociales y el pie de página del portal público.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-light border rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-box-arrow-up-right me-2"></i> Ver Sitio
        </a>
    </div>
</div>

<form action="<?= BASE_URL ?>/webconfig/guardar" method="POST" enctype="multipart/form-data">
    <?= Utils::csrfField(); ?>

<div class="row g-4 mb-4">

    <!-- COLUMN 1: Empresa Info & Appearance -->
    <div class="col-lg-7 d-flex flex-column gap-4">
        
        <!-- Empresa Info -->
        <div class="admin-card card shadow-sm">
            <div class="card-header bg-transparent border-bottom px-4 py-3 pb-0 border-0">
                <h6 class="fw-bold mb-0 text-dark pt-2"><i class="bi bi-building text-primary me-2"></i>Información de la Empresa</h6>
            </div>
            <div class="card-body p-4 p-xl-5">

                <?php
                $e = $empresa;
                $e_nombre = is_object($e) ? ($e->nombre_empresa ?? $e->nombre ?? '') : ($e['nombre'] ?? '');
                $e_ruc = is_object($e) ? ($e->ruc ?? '') : ($e['ruc'] ?? '');
                $e_dir = is_object($e) ? ($e->direccion ?? '') : ($e['direccion'] ?? '');
                $e_tel = is_object($e) ? ($e->telefono ?? '') : ($e['telefono'] ?? '');
                $e_email = is_object($e) ? ($e->email ?? $e->email_contacto ?? '') : ($e['email'] ?? '');
                $e_msg = is_object($e) ? ($e->mensaje ?? '') : ($e['mensaje'] ?? '');
                $e_logo = is_object($e) ? ($e->logo ?? '') : ($e['logo'] ?? '');
                ?>

                <div class="mb-4">
                    <label class="admin-form-label">Nombre de la Empresa</label>
                    <input type="text" name="nombre" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($e_nombre) ?>" required>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="admin-form-label">RUC / Tax ID</label>
                        <input type="text" name="ruc" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($e_ruc) ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="admin-form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($e_tel) ?>">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="admin-form-label">Email de Contacto</label>
                        <input type="email" name="email" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($e_email) ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="admin-form-label">Dirección / Sede Central</label>
                        <input type="text" name="direccion" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($e_dir) ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="admin-form-label">Eslogan o Resumen Corto (Aparece en el pie de página)</label>
                    <textarea name="footer_descripcion" class="form-control admin-form-control bg-light" rows="3"><?= htmlspecialchars($config->footer_descripcion ?? 'Centro de excelencia en fabricación digital y manufactura avanzada B2B.') ?></textarea>
                </div>

                <div class="mb-5">
                    <label class="admin-form-label">Historia o Mensaje Corporativo</label>
                    <textarea name="mensaje" class="form-control admin-form-control bg-light" rows="3"><?= htmlspecialchars($e_msg) ?></textarea>
                </div>

                <!-- Logo -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <label class="admin-form-label mb-0">Identidad Visual (Logo)</label>
                        <?php if(!empty($e_logo)): ?>
                            <a href="<?= BASE_URL ?>/webconfig/eliminarLogo" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm">
                                <i class="bi bi-trash me-1"></i>Remover Logo
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="img-preview-box mb-3 <?= !empty($e_logo) ? '' : 'd-none' ?>" id="previewLogo_box" style="height: 120px; background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        <?php if(!empty($e_logo)): ?>
                            <?php $logo_src = strpos($e_logo,'http')===0 ? $e_logo : BASE_URL.'/assets/img/logo/'.$e_logo; ?>
                            <img src="<?= htmlspecialchars($logo_src) ?>" id="previewLogo_img" class="w-100 h-100" style="object-fit:contain; padding: 10px;" alt="Logo Actual">
                        <?php else: ?>
                            <img src="" id="previewLogo_img" class="w-100 h-100" style="object-fit:contain; padding: 10px;" alt="preview">
                        <?php endif; ?>
                    </div>

                    <div class="img-upload-zone" id="upload_zone_logo" style="min-height: 120px; padding: 20px;">
                        <input type="file" name="logo" id="logo_upload" accept=".jpg,.jpeg,.png,.webp,.svg" onchange="adminImgPreview(this, 'previewLogo_img', 'upload_zone_logo')">
                        <div class="text-secondary fw-bold mb-1">
                            <i class="bi bi-image fs-4 d-block mb-1 text-primary"></i>
                            Haz clic o arrastra tu logo corporativo
                        </div>
                        <span class="small d-block text-muted mt-1">Recomendado: SVG o PNG fondo transparente</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- COLUMN 2: Contact, Social, WhatsApp, Hours -->
    <div class="col-lg-5 d-flex flex-column gap-4">

        <!-- WhatsApp -->
        <div class="admin-card card">
            <div class="card-header bg-transparent border-bottom px-4 py-3 pb-0 border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark pt-2"><i class="bi bi-whatsapp text-success me-2"></i>Canal de Ventas WhatsApp</h6>
                <div class="form-check form-switch custom-switch-md">
                    <input type="hidden" name="whatsapp_active" value="NO">
                    <input class="form-check-input" type="checkbox" role="switch" name="whatsapp_active" value="SI" 
                           <?= ($config->whatsapp_active ?? 'SI') === 'SI' ? 'checked' : '' ?>>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="mb-4">
                    <label class="admin-form-label">Número de WhatsApp Asignado</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-success"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" name="whatsapp_numero" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($config->whatsapp_numero ?? '51925624456') ?>" placeholder="Ej: 51999999999">
                    </div>
                    <div class="form-text small">Números seguidos incluyendo el código de país.</div>
                </div>
                <div class="mb-0">
                    <label class="admin-form-label">Texto inicial para clientes</label>
                    <input type="text" name="whatsapp_texto" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($config->whatsapp_texto ?? 'Hola Aitanas Fab Lab, quiero más información') ?>">
                </div>
            </div>
        </div>

        <!-- Business Hours -->
        <div class="admin-card card">
            <div class="card-header bg-transparent border-bottom px-4 py-3 pb-0 border-0">
                <h6 class="fw-bold mb-0 text-dark pt-2"><i class="bi bi-clock text-primary me-2"></i>Jornada Laboral</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="admin-form-label">Lunes a Viernes</label>
                    <input type="text" name="horario_semana" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($config->horario_semana ?? '9:00 – 18:00') ?>" placeholder="Ej: 9:00 – 18:00">
                </div>
                <div class="mb-0">
                    <label class="admin-form-label">Sábados y Domingos</label>
                    <input type="text" name="horario_sabado" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($config->horario_sabado ?? '9:00 – 13:00') ?>" placeholder="Ej: 9:00 – 13:00 / Cerrado">
                </div>
            </div>
        </div>

        <!-- Tienda e Interacción -->
        <div class="admin-card card">
            <div class="card-header bg-transparent border-bottom px-4 py-3 pb-0 border-0">
                <h6 class="fw-bold mb-0 text-dark pt-2"><i class="bi bi-cart-check text-primary me-2"></i>Funciones de Tienda y Catálogo</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <!-- Quick View -->
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border border-light">
                        <div>
                            <div class="fw-bold text-dark small">Vista Rápida de Productos</div>
                            <div class="text-muted" style="font-size:0.7rem;">Modal informativo desde el catálogo</div>
                        </div>
                        <div class="form-check form-switch custom-switch-md">
                            <input type="hidden" name="quickview_active" value="NO">
                            <input class="form-check-input" type="checkbox" role="switch" name="quickview_active" value="SI" 
                                   <?= ($config->quickview_active ?? 'SI') === 'SI' ? 'checked' : '' ?>>
                        </div>
                    </div>
                    <!-- Favoritos -->
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light bg-opacity-50">
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3">
                                        <i class="bi bi-heart-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Sistema de Favoritos</h6>
                                        <small class="text-muted">Lista de deseos (Wishlist)</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="module_eco_favoritos" value="1" <?= ($config->module_eco_favoritos ?? '1') == '1' ? 'checked' : '' ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Recomendaciones -->
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border border-light">
                        <div>
                            <div class="fw-bold text-dark small">Recomendaciones: "Seguro que te gusta"</div>
                            <div class="text-muted" style="font-size:0.7rem;">Sugerencias en producto y carrito</div>
                        </div>
                        <div class="form-check form-switch custom-switch-md">
                            <input type="hidden" name="recomienda_active" value="NO">
                            <input class="form-check-input" type="checkbox" role="switch" name="recomienda_active" value="SI" 
                                   <?= ($config->recomienda_active ?? 'SI') === 'SI' ? 'checked' : '' ?>>
                        </div>
                    </div>
                    <!-- Historial -->
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border border-light">
                        <div>
                            <div class="fw-bold text-dark small">Historial de Vistos Recientemente</div>
                            <div class="text-muted" style="font-size:0.7rem;">Recordatorio de productos visitados</div>
                        </div>
                        <div class="form-check form-switch custom-switch-md">
                            <input type="hidden" name="historial_active" value="NO">
                            <input class="form-check-input" type="checkbox" role="switch" name="historial_active" value="SI" 
                                   <?= ($config->historial_active ?? 'SI') === 'SI' ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Social Media -->
        <div class="admin-card card">
            <div class="card-header bg-transparent border-bottom px-4 py-3 pb-0 border-0">
                <h6 class="fw-bold mb-0 text-dark pt-2"><i class="bi bi-share text-primary me-2"></i>Presencia en Redes</h6>
            </div>
            <div class="card-body p-4">
                <?php $socials = [
                    ['key'=>'social_facebook',  'icon'=>'bi-facebook',  'color'=>'#1877f2', 'label'=>'Página de Facebook',  'placeholder'=>'https://facebook.com/...'],
                    ['key'=>'social_instagram', 'icon'=>'bi-instagram', 'color'=>'#e1306c', 'label'=>'Perfil de Instagram', 'placeholder'=>'https://instagram.com/...'],
                    ['key'=>'social_tiktok',    'icon'=>'bi-tiktok',    'color'=>'#010101', 'label'=>'Canal de TikTok',    'placeholder'=>'https://tiktok.com/@...'],
                    ['key'=>'social_youtube',   'icon'=>'bi-youtube',   'color'=>'#ff0000', 'label'=>'Videos de YouTube',   'placeholder'=>'https://youtube.com/@...'],
                ]; ?>
                <div class="row g-3">
                    <?php foreach($socials as $s): ?>
                    <div class="col-12">
                        <label class="form-label fw-bold text-muted small text-uppercase mb-1" style="font-size: 0.75rem;"><?= $s['label'] ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0" style="color:<?= $s['color'] ?>;"><i class="bi <?= $s['icon'] ?>"></i></span>
                            <input type="url" name="<?= $s['key'] ?>" class="form-control admin-form-control bg-light" value="<?= htmlspecialchars($config->{$s['key']} ?? '') ?>" placeholder="<?= $s['placeholder'] ?>">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="pb-5 mb-5 d-flex">
    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-5 py-3 shadow-sm w-100" style="font-size: 1.1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> Guardar Toda la Configuración
    </button>
</div>
</form>

<script>
/**
 * Aplica temas de color predefinidos a los inputs
 */
function adminApplyTheme(preset) {
    if(!preset) return;
    
    const themes = {
        // [Primary, Secondary, Accent, BG, BG_Alt, Border, Text, Text_Muted]
        'default':   ['#0A0F1C', '#2563EB', '#00D2FF', '#F4F7F9', '#FFFFFF', '#E2E8F0', '#1E293B', '#64748B'],
        'darkmode':  ['#000000', '#3B82F6', '#60A5FA', '#0F172A', '#1E293B', '#334155', '#F8FAFC', '#94A3B8'],
        'minimal':   ['#FFFFFF', '#000000', '#4B5563', '#F9FAFB', '#FFFFFF', '#D1D5DB', '#111827', '#6B7280'],
        'forest':    ['#064E3B', '#10B981', '#34D399', '#ECFDF5', '#FFFFFF', '#D1FAE5', '#064E3B', '#059669'],
        'luxury':    ['#1C1917', '#D97706', '#F59E0B', '#FAF7F5', '#FFFFFF', '#E7E5E4', '#1C1917', '#78716C']
    };
    
    const colors = themes[preset];
    if(colors) {
        document.getElementById('color_primary').value    = colors[0];
        document.getElementById('color_secondary').value  = colors[1];
        document.getElementById('color_accent').value     = colors[2];
        document.getElementById('color_bg').value         = colors[3];
        document.getElementById('color_bg_alt').value     = colors[4];
        document.getElementById('color_border').value     = colors[5];
        document.getElementById('color_text').value       = colors[6];
        document.getElementById('color_text_muted').value = colors[7];
        
        // Visual feedback
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: `Tema "${preset.toUpperCase()}" cargado. Guarda para aplicarlo a toda la tienda.`,
            showConfirmButton: false,
            timer: 2500
        });
    }
}
</script>

<style>
/* Custom Switch Sizes */
.custom-switch-md .form-check-input { width: 2.4rem; height: 1.2rem; cursor: pointer; }
.custom-switch-lg .form-check-input { width: 3rem; height: 1.5rem; cursor: pointer; }

/* Color pickers specific style */
.form-control-color {
    cursor: pointer;
    background: transparent !important;
}
</style>
<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
