<?php $page_title = "Visual Studio Pro | Master Edition v5.0"; require_once '../app/views/admin/layout/admin_header.php'; ?>
<?php 
    // Seguridad ante nulos para evitar advertencias en PHP 8.1+
    $config = $config ?? new stdClass();
?>

<?php if(isset($msg) && $msg === 'saved'): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Branding Global Actualizado', showConfirmButton:false, timer:3000 });
    });
</script>
<?php endif; ?>

<style>
/* STUDIO LAYOUT - MASTER EDITION */
.studio-container { display: flex; gap: 3rem; align-items: flex-start; max-width: 1700px; margin: 0 auto; padding-bottom: 100px; }
.studio-sidebar { width: 480px; flex-shrink: 0; position: sticky; top: 100px; height: calc(100vh - 140px); overflow-y: auto; padding-right: 25px; scrollbar-width: none; }
.studio-sidebar::-webkit-scrollbar { display: none; }
.studio-canvas { flex-grow: 1; display: flex; justify-content: center; align-items: flex-start; padding: 4rem 2rem; background: #eef2f6; border-radius: 4rem; border: 1px solid #d1d9e6; min-height: 850px; box-shadow: inset 0 0 100px rgba(0,0,0,0.05); }

/* DEVICE MOCKUP V2 (EXTENDED) */
.device-frame {
    width: 380px; height: 780px; background: #000; border: 14px solid #1a1a1a; border-radius: 4rem;
    box-shadow: 0 80px 160px -30px rgba(0,0,0,0.5); position: relative; overflow: hidden;
    display: flex; flex-direction: column;
}
.device-notch {
    position: absolute; top: 0; left: 50%; transform: translateX(-50%);
    width: 150px; height: 30px; background: #1a1a1a; border-bottom-left-radius: 1.5rem;
    border-bottom-right-radius: 1.5rem; z-index: 100;
}

#preview-scope {
    all: unset; display: flex; flex-direction: column; width: 100%; height: 100%; 
    background: var(--p-bg); color: var(--p-text); overflow-y: auto; overflow-x: hidden;
    transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); font-family: 'Outfit', sans-serif; font-size: 14px;
}
#preview-scope::-webkit-scrollbar { width: 0px; }

/* MOCKUP COMPONENTS */
.mock-navbar { background: var(--p-nav-bg); padding: 2.2rem 1.5rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--p-border); }
.mock-hero { background: linear-gradient(135deg, var(--p-primary) 0%, var(--p-secondary) 100%); color: #fff; padding: 3rem 1.5rem; text-align: center; position: relative; }
.mock-hero h4 { font-size: 1.6rem; font-weight: 800; margin-bottom: 0.5rem; line-height: 1.2; color: #fff !important; }
.mock-hero p { font-size: 0.8rem; opacity: 0.8; margin-bottom: 1rem; color: #fff !important; }

.mock-layout { display: flex; padding: 1.5rem; gap: 1rem; }
.mock-sidebar { width: 80px; flex-shrink: 0; }
.mock-side-item { height: 8px; background: var(--p-border); border-radius: 4px; margin-bottom: 12px; width: 100%; }
.mock-side-item.active { background: var(--p-secondary); width: 85%; }

.mock-main { flex-grow: 1; }
.mock-card { background: var(--p-bg-alt); border: 1px solid var(--p-border); padding: 1.2rem; border-radius: var(--p-radius-lg); box-shadow: var(--p-shadow-md); text-align: left; }
.mock-card-img { width: 100%; height: 100px; background: var(--p-bg); border-radius: var(--p-radius-md); margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; border: 1px solid var(--p-border); }
.mock-card h6 { color: var(--p-titles); font-weight: 800; font-size: 0.9rem; margin-bottom: 5px; }
.mock-price { color: var(--p-price); font-size: 1.2rem; font-weight: 800; margin-bottom: 10px; }
.mock-btn { background: var(--p-secondary); color: #fff; padding: 0.6rem; border-radius: var(--p-radius-sm); font-weight: 700; font-size: 0.75rem; text-align: center; display: block; box-shadow: 0 4px 10px var(--p-selection); }

.mock-footer { background: var(--p-footer-bg); color: var(--p-footer-text); padding: 3rem 1.5rem; margin-top: auto; border-top: 4px solid var(--p-secondary); text-align: center; }

/* PICKERS & ACCORDION */
.picker-container { background: #fff; border-radius: 1.8rem; padding: 0.5rem 1.5rem; margin-bottom: 1.5rem; border: 1px solid #e2e8f0; }
.picker-row { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 0; border-bottom: 1px solid #f1f5f9; }
.picker-row:last-child { border-bottom: 0; }
.picker-info h6 { font-size: 0.95rem; font-weight: 800; color: #0f172a; margin:0; }
.picker-info small { font-size: 0.75rem; color: #64748b; }

.circle-picker {
    -webkit-appearance: none; border: 0; width: 44px; height: 44px; padding: 0; 
    cursor: pointer; border-radius: 50%; box-shadow: 0 0 0 3px #fff, 0 0 0 5px #e2e8f0; 
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.circle-picker:hover { transform: scale(1.15) rotate(15deg); box-shadow: 0 0 0 3px #fff, 0 0 0 5px #2563eb; }
.circle-picker::-webkit-color-swatch { border: none; border-radius: 50%; }

.accordion-button { font-size: 1.05rem; font-weight: 900; padding: 1.5rem; border-radius: 1.8rem !important; margin-bottom: 0; }
.accordion-item { border: 0 !important; margin-bottom: 1rem; border-radius: 2rem !important; overflow: hidden; box-shadow: 0 15px 30px -5px rgba(0,0,0,0.06); }

/* PRESETS */
.preset-grid { display: grid; grid-template-columns: 1fr; gap: 0.8rem; margin-bottom: 40px; }
.preset-card { 
    background: #fff; border: 1px solid #e2e8f0; border-radius: 1.5rem; padding: 1.2rem; 
    cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 15px;
}
.preset-card:hover { transform: translateX(12px); border-color: #2563eb; box-shadow: 10px 10px 30px rgba(0,0,0,0.05); }
.palette-strip { display: flex; gap: 2px; border-radius: 50px; overflow: hidden; padding: 3px; background: #f1f5f9; }
.ps-dot { width: 14px; height: 14px; border-radius: 50%; }
.preset-name { font-size: 0.95rem; font-weight: 800; color: #1e293b; flex-grow: 1; }
</style>

<div class="admin-page-header mb-5 mt-4">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-stars text-primary me-2"></i>Design Lab 5.0 <span class="badge bg-primary-subtle text-primary ms-2 fs-6 rounded-pill">Master Edition</span></h2>
            <p class="text-muted mb-0">Transformación absoluta de marca con sincronización en tiempo real.</p>
        </div>
        <button type="submit" form="visualLabForm" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg fw-bold transition-all hover-transform-y">
            <i class="bi bi-shield-check me-2"></i> GUARDAR BRANDING
        </button>
    </div>
</div>

<form action="<?= BASE_URL ?>/webconfig/guardar" method="POST" id="visualLabForm">
    <?= Utils::csrfField(); ?>
    <input type="hidden" name="source" value="temas">

    <div class="studio-container">
        
        <div class="studio-sidebar">
            
            <div class="accordion" id="studioAccordion">
                
                <!-- SECCION 1: CORE -->
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#sc1"><i class="bi bi-palette-fill me-3 text-primary"></i>Identidad Maestra</button></h2>
                    <div id="sc1" class="accordion-collapse collapse show">
                        <div class="accordion-body px-3 py-1">
                            <div class="picker-container">
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Primario Directivo</h6><small>Voz principal de la marca</small></div>
                                    <input type="color" name="theme_color_primary" id="c_primary" class="circle-picker" value="<?= $config->theme_color_primary ?? '#0A0F1C' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Secundario Acción</h6><small>Botones y conversiones</small></div>
                                    <input type="color" name="theme_color_secondary" id="c_secondary" class="circle-picker" value="<?= $config->theme_color_secondary ?? '#2563EB' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Acento Vibrante</h6><small>Destacados y badges</small></div>
                                    <input type="color" name="theme_color_accent" id="c_accent" class="circle-picker" value="<?= $config->theme_color_accent ?? '#00D2FF' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Color de Iconos</h6><small>Detalle gráfico global</small></div>
                                    <input type="color" name="theme_color_icon" id="c_icon" class="circle-picker" value="<?= $config->theme_color_icon ?? '#2563EB' ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECCION 2: TIPOGRAFÍA -->
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sc2"><i class="bi bi-fonts me-3 text-primary"></i>Tipografía & Jerarquía</button></h2>
                    <div id="sc2" class="accordion-collapse collapse">
                        <div class="accordion-body px-3 py-1">
                            <div class="picker-container">
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Color Títulos</h6><small>Titulares (H1 - H6)</small></div>
                                    <input type="color" name="theme_color_titles" id="c_titles" class="circle-picker" value="<?= $config->theme_color_titles ?? '#0A0F1C' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Texto Principal</h6><small>Cuerpo y lectura</small></div>
                                    <input type="color" name="theme_color_text" id="c_text" class="circle-picker" value="<?= $config->theme_color_text ?? '#1E293B' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Texto Muted</h6><small>Info secundaria</small></div>
                                    <input type="color" name="theme_color_text_muted" id="c_text_muted" class="circle-picker" value="<?= $config->theme_color_text_muted ?? '#64748B' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Color Enlaces</h6><small>Links interactivos</small></div>
                                    <input type="color" name="theme_color_link" id="c_link" class="circle-picker" value="<?= $config->theme_color_link ?? '#2563EB' ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECCION 3: SUPERFICIES -->
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sc3"><i class="bi bi-box-fill me-3 text-primary"></i>Superficies & Atmosphere</button></h2>
                    <div id="sc3" class="accordion-collapse collapse">
                        <div class="accordion-body px-3 py-1">
                            <div class="picker-container">
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Fondo Global</h6><small>Atmósfera base</small></div>
                                    <input type="color" name="theme_color_bg" id="c_bg" class="circle-picker" value="<?= $config->theme_color_bg ?? '#F4F7F9' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Fondo Tarjetas</h6><small>Superficie de productos</small></div>
                                    <input type="color" name="theme_color_bg_alt" id="c_bg_alt" class="circle-picker" value="<?= $config->theme_color_bg_alt ?? '#FFFFFF' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Bordes & Líneas</h6><small>Separadores sutiles</small></div>
                                    <input type="color" name="theme_color_border" id="c_border" class="circle-picker" value="<?= $config->theme_color_border ?? '#E2E8F0' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Links Footer</h6><small>Color de enlaces en el pie</small></div>
                                    <input type="color" name="theme_color_footer_link" id="c_footer_link" class="circle-picker" value="<?= $config->theme_color_footer_link ?? '#94A3B8' ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECCION 4: NAVEGACION -->
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sc4"><i class="bi bi-compass-fill me-3 text-primary"></i>Header & Nav</button></h2>
                    <div id="sc4" class="accordion-collapse collapse">
                        <div class="accordion-body px-3 py-1">
                            <div class="picker-container">
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Fondo Navbar</h6></div>
                                    <input type="color" name="theme_color_nav_bg" id="c_nav_bg" class="circle-picker" value="<?= $config->theme_color_nav_bg ?? '#FFFFFF' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Texto Nav</h6></div>
                                    <input type="color" name="theme_color_nav_text" id="c_nav_text" class="circle-picker" value="<?= $config->theme_color_nav_text ?? '#1E293B' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Iconos Nav</h6></div>
                                    <input type="color" name="theme_color_nav_icon" id="c_nav_icon" class="circle-picker" value="<?= $config->theme_color_nav_icon ?? '#1E293B' ?>">
                                </div>
                                <div class="picker-row">
                                    <div class="picker-info"><h6>Color Precio</h6></div>
                                    <input type="color" name="theme_color_price" id="c_price" class="circle-picker" value="<?= $config->theme_color_price ?? '#2563EB' ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <h6 class="small fw-bold text-muted text-uppercase mb-3 mt-4" style="letter-spacing:1px;">Temas Maestro (Curaduría V5)</h6>
            <div class="preset-grid">
                <div class="preset-card" onclick="applyV5('original')">
                    <div class="palette-strip"><div class="ps-dot" style="background:#0A0F1C"></div><div class="ps-dot" style="background:#2563EB"></div><div class="ps-dot" style="background:#44403C"></div></div>
                    <span class="preset-name">DISEÑO ORIGINAL (Classic)</span>
                </div>
                <div class="preset-card" onclick="applyV5('midnight')">
                    <div class="palette-strip"><div class="ps-dot" style="background:#000000"></div><div class="ps-dot" style="background:#3B82F6"></div><div class="ps-dot" style="background:#0A0A0A"></div></div>
                    <span class="preset-name">Midnight OLED (Deep)</span>
                </div>
                <div class="preset-card" onclick="applyV5('luxury')">
                    <div class="palette-strip"><div class="ps-dot" style="background:#1C1917"></div><div class="ps-dot" style="background:#D97706"></div><div class="ps-dot" style="background:#FDFCFB"></div></div>
                    <span class="preset-name">Luxury Gold (Elite)</span>
                </div>
                <div class="preset-card" onclick="applyV5('sakura')">
                    <div class="palette-strip"><div class="ps-dot" style="background:#4C0519"></div><div class="ps-dot" style="background:#DB2777"></div><div class="ps-dot" style="background:#FFF1F2"></div></div>
                    <span class="preset-name">Sakura Boutique (Elegance)</span>
                </div>
                <div class="preset-card" onclick="applyV5('forest')">
                    <div class="palette-strip"><div class="ps-dot" style="background:#064E3B"></div><div class="ps-dot" style="background:#10B981"></div><div class="ps-dot" style="background:#F0FDF4"></div></div>
                    <span class="preset-name">Eco Forest (Natural)</span>
                </div>
            </div>

        </div>

        <!-- CANVAS CON MOCKUP EXTENDIDO -->
        <div class="studio-canvas">
            <div class="device-frame">
                <div class="device-notch"></div>
                <div id="preview-scope">
                    
                    <div class="mock-navbar">
                        <div class="fw-bold" style="color:var(--p-primary)">AITANA'S LAB</div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-search" style="color:var(--p-nav-icon)"></i>
                            <i class="bi bi-cart3" style="color:var(--p-nav-icon)"></i>
                        </div>
                    </div>

                    <div class="mock-hero">
                        <h4>Transformación Total</h4>
                        <p>Diseño cohesionado en cada rincón.</p>
                        <div class="bg-white text-dark rounded-pill px-3 py-1 d-inline-block fw-bold" style="font-size:10px;">VERSION 5.0</div>
                    </div>

                    <div class="mock-layout">
                        <div class="mock-sidebar">
                            <div class="mock-side-item active"></div>
                            <div class="mock-side-item"></div>
                            <div class="mock-side-item"></div>
                            <div class="mock-side-item"></div>
                        </div>
                        <div class="mock-main">
                            <div class="mock-card">
                                <div class="mock-card-img position-relative">
                                    <i class="bi bi-cpu" style="font-size:2.5rem; color:var(--p-icon); opacity:0.4;"></i>
                                    <i class="bi bi-heart-fill position-absolute top-0 end-0 m-2" style="color:#EF4444; font-size:1.2rem;"></i>
                                </div>
                                <h6>Módulo Industrial <i class="bi bi-patch-check-fill ms-1" style="color:var(--p-icon)"></i></h6>
                                <p style="font-size:10px; color:var(--p-text-muted); margin-bottom:10px;">Control total de precisión.</p>
                                <div class="mock-price">$1,250.00</div>
                                <div class="mock-btn">AÑADIR A CESTA</div>
                            </div>
                        </div>
                    </div>

                    <div class="mock-footer">
                        <div class="d-flex justify-content-center gap-3 mb-3">
                            <i class="bi bi-facebook" style="color:var(--p-footer-text); opacity:0.5;"></i>
                            <i class="bi bi-instagram" style="color:var(--p-footer-text); opacity:0.5;"></i>
                            <i class="bi bi-whatsapp" style="color:#FFF; background:#25D366; padding:4px; border-radius:50%; font-size:12px;"></i>
                        </div>
                        <p style="font-size:10px; color:var(--p-footer-text); opacity:0.6;">© 2026 Aitana's Fab Lab Studio.</p>
                    </div>

                </div>
            </div>
        </div>

    </div>
</form>

<script>
// STUDIO MASTER ENGINE V5.2 - ULTRA ROBUST
(function() {
    const st_scope = document.getElementById('preview-scope');
    const st_frame = document.querySelector('.device-frame');
    
    // Helper para obtener elementos con seguridad
    const st_get = (id) => document.getElementById(id);

    const st_sync = () => {
        if(!st_scope) return;
        try {
            const tokens = {
                '--p-primary':      st_get('c_primary')?.value   || '#0A0F1C',
                '--p-secondary':    st_get('c_secondary')?.value || '#2563EB',
                '--p-accent':       st_get('c_accent')?.value    || '#00D2FF',
                '--p-icon':         st_get('c_icon')?.value      || '#2563EB',
                '--p-titles':       st_get('c_titles')?.value    || '#0A0F1C',
                '--p-text':         st_get('c_text')?.value      || '#1E293B',
                '--p-text-muted':   st_get('c_text_muted')?.value|| '#64748B',
                '--p-link':         st_get('c_link')?.value      || '#2563EB',
                '--p-bg':           st_get('c_bg')?.value        || '#F4F7F9',
                '--p-bg-alt':       st_get('c_bg_alt')?.value    || '#FFFFFF',
                '--p-border':       st_get('c_border')?.value    || '#E2E8F0',
                '--p-nav-bg':       st_get('c_nav_bg')?.value    || '#FFFFFF',
                '--p-nav-text':     st_get('c_nav_text')?.value  || '#1E293B',
                '--p-nav-icon':     st_get('c_nav_icon')?.value  || '#1E293B',
                '--p-price':        st_get('c_price')?.value     || '#2563EB',
                '--p-footer-bg':    st_get('c_footer_bg')?.value || '#0A0F1C',
                '--p-footer-text':  st_get('c_footer_text')?.value || '#FFFFFF',
                '--p-footer-link':  st_get('c_footer_link')?.value || '#94A3B8'
            };

            Object.entries(tokens).forEach(([key, val]) => {
                st_scope.style.setProperty(key, val);
            });
            
            // Tokens derivados
            st_scope.style.setProperty('--p-selection', (st_get('c_secondary')?.value || '#2563EB') + '30');
        } catch(e) { console.error("Sync Error:", e); }
    };

    // Aplicación de Temas Maestros
    window.applyV5 = function(themeId) {
        const presets = {
            'original': { cp:'#0A0F1C', cs:'#2563EB', ca:'#00D2FF', ci:'#2563EB', ct:'#0A0F1C', ctx:'#1E293B', cm:'#64748B', cl:'#2563EB', bg:'#F4F7F9', ba:'#FFFFFF', cb:'#E2E8F0', nb:'#FFFFFF', nt:'#1E293B', ni:'#1E293B', pr:'#2563EB', fb:'#0A0F1C', ft:'#FFFFFF', fl:'#94A3B8' },
            'midnight': { cp:'#000000', cs:'#3B82F6', ca:'#60A5FA', ci:'#3B82F6', ct:'#FFFFFF', ctx:'#CBD5E1', cm:'#94A3B8', cl:'#3B82F6', bg:'#0A0A0A', ba:'#000000', cb:'#1E293B', nb:'#000000', nt:'#FFFFFF', ni:'#FFFFFF', pr:'#3B82F6', fb:'#000000', ft:'#FFFFFF', fl:'#94A3B8' },
            'luxury':   { cp:'#1C1917', cs:'#D97706', ca:'#F59E0B', ci:'#D97706', ct:'#1C1917', ctx:'#44403C', cm:'#78716C', cl:'#D97706', bg:'#FDFCFB', ba:'#FFFFFF', cb:'#A8A29E', nb:'#FDFCFB', nt:'#1C1917', ni:'#1C1917', pr:'#D97706', fb:'#1C1917', ft:'#FAF9F6', fl:'#D97706' },
            'sakura':   { cp:'#4C0519', cs:'#DB2777', ca:'#F472B6', ci:'#DB2777', ct:'#4C0519', ctx:'#500724', cm:'#9D174D', cl:'#DB2777', bg:'#FFF1F2', ba:'#FFFFFF', cb:'#FFE4E6', nb:'#FFFFFF', nt:'#4C0519', ni:'#4C0519', pr:'#DB2777', fb:'#4C0519', ft:'#FFFFFF', fl:'#DB2777' },
            'forest':   { cp:'#064E3B', cs:'#10B981', ca:'#34D399', ci:'#10B981', ct:'#FFFFFF', ctx:'#ECFDF5', cm:'#A7F3D0', cl:'#10B981', bg:'#022C22', ba:'#064E3B', cb:'#065F46', nb:'#064E3B', nt:'#FFFFFF', ni:'#FFFFFF', pr:'#10B981', fb:'#022C22', ft:'#FFFFFF', fl:'#34D399' }
        };

        const d = presets[themeId];
        if(!d) return;

        // Reset visual instantly
        st_scope.style.transition = 'none';

        try {
            const mapping = {
                'c_primary': d.cp, 'c_secondary': d.cs, 'c_accent': d.ca, 'c_icon': d.ci,
                'c_titles': d.ct, 'c_text': d.ctx, 'c_text_muted': d.cm, 'c_link': d.cl,
                'c_bg': d.bg, 'c_bg_alt': d.ba, 'c_border': d.cb,
                'c_nav_bg': d.nb, 'c_nav_text': d.nt, 'c_nav_icon': d.ni, 'c_price': d.pr,
                'c_footer_bg': d.fb, 'c_footer_text': d.ft, 'c_footer_link': d.fl
            };

            Object.entries(mapping).forEach(([id, val]) => {
                const el = st_get(id);
                if(el) el.value = val;
            });

            st_sync();

            // Pulse effect
            if(st_frame) {
                st_frame.style.transition = 'none';
                st_frame.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    st_frame.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    st_frame.style.transform = 'scale(1)';
                }, 10);
            }

            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Tema Master Aplicado', showConfirmButton: false, timer: 1000 });
        } catch(e) { console.error("Theme Apply Error:", e); }
    };

    // Listeners
    document.querySelectorAll('.studio-sidebar input').forEach(input => {
        input.addEventListener('input', () => {
            st_scope.style.transition = 'all 0.3s ease';
            st_sync();
        });
    });

    window.addEventListener('load', st_sync);
})();
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>
