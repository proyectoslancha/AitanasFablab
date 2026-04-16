<?php
/**
 * _auth_modal.php
 * Unified Login / Register modal with Google OAuth.
 * Included at the bottom of header.php.
 */
?>

<!-- ===== UNIFIED AUTH MODAL ===== -->
<div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Close button -->
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Cerrar" style="background-color: rgba(0,0,0,0.06); padding: 0.5rem; border-radius: 50%;"></button>

            <div class="modal-body p-0">

                <!-- Tabs -->
                <div class="d-flex border-bottom" id="authTabs">
                    <button class="auth-tab-btn flex-fill py-3 fw-bold fs-6 border-0 bg-transparent text-muted" id="tabLogin" onclick="switchAuthTab('login')">
                        Iniciar Sesión
                    </button>
                    <button class="auth-tab-btn flex-fill py-3 fw-bold fs-6 border-0 bg-transparent text-muted" id="tabRegistro" onclick="switchAuthTab('registro')">
                        Crear Cuenta
                    </button>
                </div>

                <div class="p-4 p-md-5">

                    <!-- Google Sign-In Button -->
                    <div class="mb-4">
                        <button id="googleSignInBtn" type="button" onclick="handleGoogleAuth()"
                                class="btn w-100 d-flex align-items-center justify-content-center gap-3 fw-semibold rounded-pill border py-2 px-4"
                                style="border-color: #dadce0; background:#fff; color:#3c4043; font-size:0.95rem; box-shadow:0 1px 3px rgba(0,0,0,0.08); transition:box-shadow 0.2s;"
                                onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'"
                                onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)'">
                            <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            Continuar con Google
                        </button>
                    </div>

                    <!-- Divider -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="flex-grow-1" style="height:1px; background:#e9ecef;"></div>
                        <span class="text-muted small fw-medium px-1">o continúa con email</span>
                        <div class="flex-grow-1" style="height:1px; background:#e9ecef;"></div>
                    </div>

                    <!-- LOGIN PANEL -->
                    <div id="panelLogin">

                        <?php if(isset($_SESSION['error_login'])): ?>
                        <div class="alert alert-danger d-flex align-items-center rounded-3 mb-3 border-0 bg-danger bg-opacity-10 text-danger fw-medium py-2 px-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <small><?=$_SESSION['error_login']?></small>
                        </div>
                        <?php Utils::deleteSession('error_login'); ?>
                        <?php endif; ?>

                        <?php if(isset($_SESSION['reset_complete'])): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3 mb-3 border-0 bg-success bg-opacity-10 text-success fw-medium py-2 px-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <small>¡Contraseña restablecida! Ya puedes entrar.</small>
                        </div>
                        <?php Utils::deleteSession('reset_complete'); ?>
                        <?php endif; ?>

                        <form action="<?=base_url?>storeuser/identificar" method="POST">
    <?= Utils::csrfField(); ?>
                            <div class="form-floating mb-3">
                                <input type="email" id="loginEmail" name="email" class="form-control bg-light border-0 rounded-3" placeholder="Correo" required>
                                <label for="loginEmail" class="text-muted"><i class="bi bi-envelope me-1"></i> Correo Electrónico</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="password" id="loginPassword" name="password" class="form-control bg-light border-0 rounded-3" placeholder="Contraseña" required>
                                <label for="loginPassword" class="text-muted"><i class="bi bi-lock me-1"></i> Contraseña</label>
                            </div>
                            <div class="text-end mb-4">
                                <a href="<?=base_url?>storeuser/olvide" class="text-muted small text-decoration-none hover-primary">¿Olvidaste tu contraseña?</a>
                            </div>
                            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                                Entrar <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            ¿No tienes cuenta?
                            <a href="javascript:void(0)" onclick="switchAuthTab('registro')" class="text-dark fw-bold text-decoration-none">Regístrate gratis</a>
                        </p>
                    </div>

                    <!-- REGISTER PANEL -->
                    <div id="panelRegistro" style="display:none;">

                        <?php if(isset($_SESSION['register']) && $_SESSION['register'] == 'complete'): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3 mb-3 border-0 bg-success bg-opacity-10 text-success fw-medium py-2 px-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <small>¡Cuenta creada! <a href="javascript:void(0)" onclick="switchAuthTab('login')" class="alert-link">Inicia sesión aquí</a>.</small>
                        </div>
                        <?php elseif(isset($_SESSION['register']) && $_SESSION['register'] == 'failed'): ?>
                        <div class="alert alert-danger d-flex align-items-center rounded-3 mb-3 border-0 bg-danger bg-opacity-10 text-danger fw-medium py-2 px-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <small>Registro fallido. Verifica que el correo no esté ya registrado.</small>
                        </div>
                        <?php endif; ?>
                        <?php if(isset($_SESSION['register'])) Utils::deleteSession('register'); ?>

                        <form action="<?=base_url?>storeuser/save" method="POST">
    <?= Utils::csrfField(); ?>
                            <div class="form-floating mb-3">
                                <input type="email" id="regEmail" name="email" class="form-control bg-light border-0 rounded-3" placeholder="Correo" required>
                                <label for="regEmail" class="text-muted"><i class="bi bi-envelope me-1"></i> Correo Electrónico</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" id="regPassword" name="password" class="form-control bg-light border-0 rounded-3" placeholder="Contraseña" required minlength="6">
                                <label for="regPassword" class="text-muted"><i class="bi bi-lock me-1"></i> Contraseña (mín. 6 caracteres)</label>
                            </div>
                            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                                Crear Cuenta <i class="bi bi-person-plus-fill ms-2"></i>
                            </button>
                            <p class="text-muted text-center small mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i> Completarás tu perfil al hacer tu primer pedido.
                            </p>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            ¿Ya tienes cuenta?
                            <a href="javascript:void(0)" onclick="switchAuthTab('login')" class="text-dark fw-bold text-decoration-none">Iniciar sesión</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Google Identity Services -->
<script src="https://accounts.google.com/gsi/client" async defer></script>

<style>
.auth-tab-btn {
    transition: all 0.2s ease;
    position: relative;
    letter-spacing: -0.01em;
    border-radius: 0 !important;
}
.auth-tab-btn::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 10%;
    right: 10%;
    height: 3px;
    background: var(--core-primary, #212529);
    border-radius: 10px 10px 0 0;
    transform: scaleX(0);
    transition: transform 0.2s ease;
}
.auth-tab-btn.active { color: var(--core-primary, #212529) !important; }
.auth-tab-btn.active::after { transform: scaleX(1); }
</style>

<script>
const GOOGLE_CLIENT_ID = '<?= GOOGLE_CLIENT_ID ?>';

// ─── Tab Switcher ─────────────────────────────────────────────────────────────
function switchAuthTab(tab) {
    document.getElementById('panelLogin').style.display    = (tab === 'login')    ? '' : 'none';
    document.getElementById('panelRegistro').style.display = (tab === 'registro') ? '' : 'none';
    document.getElementById('tabLogin').classList.toggle('active', tab === 'login');
    document.getElementById('tabRegistro').classList.toggle('active', tab === 'registro');
}

function openAuthModal(tab = 'login') {
    switchAuthTab(tab);
    const modal = new bootstrap.Modal(document.getElementById('authModal'));
    modal.show();
}

// Auto-open based on session messages or query param
(function() {
    <?php if(isset($_SESSION['register']) || isset($_SESSION['error_login']) || isset($_SESSION['reset_complete'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        openAuthModal(<?php echo (isset($_SESSION['register'])) ? "'registro'" : "'login'"; ?>);
    });
    <?php endif; ?>
})();

// ─── Google OAuth ─────────────────────────────────────────────────────────────
function handleGoogleAuth() {
    google.accounts.id.initialize({
        client_id: GOOGLE_CLIENT_ID,
        callback: function(response) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?=base_url?>storeuser/oauth_google';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'credential';
            input.value = response.credential;
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
    google.accounts.id.prompt(function(notification) {
        // If One Tap is suppressed, fall back to popup
        if (notification.isNotDisplayed() || notification.isSkippedMoment()) {
            google.accounts.id.renderButton(
                document.getElementById('googleSignInBtn'),
                { theme: 'outline', size: 'large', width: 400 }
            );
            google.accounts.id.prompt();
        }
    });
}
</script>
