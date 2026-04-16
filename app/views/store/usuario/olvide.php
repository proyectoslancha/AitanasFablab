<div class="auth-page-wrapper">

    <?php if(isset($_SESSION['reset_status']) && $_SESSION['reset_status'] == 'code_sent'): ?>
    <!-- ─── ESTADO: Código enviado ─────────────────────────── -->
    <div class="auth-card">

        <div class="auth-card-header">
            <div class="auth-icon-ring success">
                <i class="bi bi-envelope-check-fill"></i>
            </div>
            <div class="auth-step-pill"><i class="bi bi-check2-circle"></i> Código enviado</div>
            <h1 class="auth-title">¡Revisa tu correo!</h1>
            <p class="auth-subtitle">
                Enviamos un código de 6 dígitos a<br>
                <strong style="color:#111827;"><?= htmlspecialchars($_SESSION['reset_email'] ?? '') ?></strong>
            </p>
        </div>

        <div class="auth-card-body">

            <?php if(isset($_SESSION['reset_code_preview'])): ?>
            <!-- MODO DEV: código visible -->
            <div class="dev-code-box">
                <div class="dev-label"><i class="bi bi-code-slash"></i> Modo desarrollo — código generado</div>
                <div class="dev-code"><?= htmlspecialchars($_SESSION['reset_code_preview']) ?></div>
                <div class="dev-note">En producción este código solo llega al correo vía SendGrid.</div>
            </div>
            <?php Utils::deleteSession('reset_code_preview'); endif; ?>

            <a href="<?=base_url?>storeuser/restablecer" class="auth-btn-primary success-btn" style="display:block; text-align:center; text-decoration:none; padding: 0.9rem;">
                <i class="bi bi-arrow-right-circle me-2"></i>Ingresar mi código
            </a>

            <div style="margin-top: 1rem; text-align: center; font-size: 0.85rem; color: #6B7280;">
                ¿No llegó el correo?
                <a href="<?=base_url?>storeuser/olvide" style="color:#2563EB; font-weight:600; text-decoration:none;">
                    Intentar de nuevo
                </a>
            </div>

        </div>
    </div>

    <?php Utils::deleteSession('reset_status');
    else: ?>
    <!-- ─── ESTADO: Formulario de email ───────────────────── -->
    <div class="auth-card">

        <div class="auth-card-header">
            <div class="auth-icon-ring">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div class="auth-step-pill"><i class="bi bi-1-circle"></i> Paso 1 de 2</div>
            <h1 class="auth-title">Recuperar acceso</h1>
            <p class="auth-subtitle">
                Ingresa tu correo y te enviaremos un<br>
                <strong style="color:#111827;">código de 6 dígitos</strong> para restablecer tu contraseña.
            </p>
        </div>

        <div class="auth-card-body">

            <?php if(isset($_SESSION['reset_status']) && $_SESSION['reset_status'] == 'failed'): ?>
            <div class="auth-alert error">
                <i class="bi bi-x-circle-fill"></i>
                <span>No encontramos una cuenta registrada con ese correo electrónico.</span>
            </div>
            <?php Utils::deleteSession('reset_status'); endif; ?>

            <form action="<?=base_url?>storeuser/send_reset" method="POST" id="formOlvide" onsubmit="handleSubmitOlvide(this)">
    <?= Utils::csrfField(); ?>

                <div class="auth-input-group">
                    <label class="auth-label" for="emailInput">Correo Electrónico</label>
                    <input
                        type="email"
                        id="emailInput"
                        name="email"
                        class="auth-input"
                        placeholder="tucorreo@ejemplo.com"
                        required
                        autofocus
                    >
                </div>

                <div style="margin-bottom: 1rem;"></div>

                <button type="submit" class="auth-btn-primary" id="btnEnviar">
                    <span class="btn-spinner" id="spinnerOlvide"></span>
                    <span class="btn-label"><i class="bi bi-send me-2"></i>Enviar código de verificación</span>
                </button>

            </form>

            <div style="margin-top: 1rem;">
                <a href="<?=base_url?>storeuser/login" class="auth-btn-ghost">
                    <i class="bi bi-arrow-left me-2"></i>Volver al inicio de sesión
                </a>
            </div>

        </div>
    </div>

    <?php endif; ?>

</div><!-- /.auth-page-wrapper -->

<script>
function handleSubmitOlvide(form) {
    const btn = document.getElementById('btnEnviar');
    btn.classList.add('loading');
    btn.disabled = true;
    // La clase CSS muestra spinner y oculta label
    document.getElementById('spinnerOlvide').style.display = 'inline-block';
}
</script>
