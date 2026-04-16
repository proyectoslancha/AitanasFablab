<div class="auth-page-wrapper">

    <div class="auth-card">

        <div class="auth-card-header">
            <div class="auth-icon-ring success">
                <i class="bi bi-key-fill"></i>
            </div>
            <div class="auth-step-pill"><i class="bi bi-2-circle"></i> Paso 2 de 2</div>
            <h1 class="auth-title">Nueva contraseña</h1>
            <p class="auth-subtitle">
                Código enviado a<br>
                <strong style="color:#111827;"><?= htmlspecialchars($_SESSION['reset_email'] ?? '') ?></strong>
            </p>
        </div>

        <div class="auth-card-body">

            <?php if(isset($_SESSION['reset_error'])): ?>
            <div class="auth-alert error">
                <i class="bi bi-x-circle-fill"></i>
                <span><?= htmlspecialchars($_SESSION['reset_error']) ?></span>
            </div>
            <?php Utils::deleteSession('reset_error'); endif; ?>

            <form action="<?=base_url?>storeuser/save_new_password" method="POST" id="formReset" onsubmit="return validateAndSubmit()">
    <?= Utils::csrfField(); ?>

                <!-- Código de 6 dígitos -->
                <div class="auth-input-group">
                    <label class="auth-label" for="codigoInput">Código de verificación</label>
                    <input
                        type="text"
                        id="codigoInput"
                        name="codigo"
                        class="auth-input code-input"
                        placeholder="000000"
                        maxlength="6"
                        pattern="\d{6}"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        required
                        autofocus
                    >
                    <p class="auth-hint"><i class="bi bi-clock me-1"></i>El código expira en 15 minutos.</p>
                </div>

                <div class="auth-divider">nueva contraseña</div>

                <!-- Nueva contraseña -->
                <div class="auth-input-group">
                    <label class="auth-label" for="passInput">Nueva contraseña</label>
                    <div style="position: relative;">
                        <input
                            type="password"
                            id="passInput"
                            name="password"
                            class="auth-input"
                            placeholder="Mínimo 6 caracteres"
                            required
                            minlength="6"
                            style="padding-right: 3rem;"
                        >
                        <button type="button" onclick="togglePass('passInput', 'eyeIcon1')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;padding:4px;">
                            <i class="bi bi-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirmar contraseña -->
                <div class="auth-input-group">
                    <label class="auth-label" for="passInput2">Confirmar contraseña</label>
                    <div style="position: relative;">
                        <input
                            type="password"
                            id="passInput2"
                            class="auth-input"
                            placeholder="Repite la contraseña"
                            required
                            minlength="6"
                            style="padding-right: 3rem;"
                            oninput="checkMatch()"
                        >
                        <button type="button" onclick="togglePass('passInput2', 'eyeIcon2')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;padding:4px;">
                            <i class="bi bi-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                    <p class="auth-hint" id="matchHint" style="display:none; color:#DC2626;">
                        <i class="bi bi-exclamation-circle me-1"></i>Las contraseñas no coinciden.
                    </p>
                    <p class="auth-hint" id="matchOk" style="display:none; color:#16A34A;">
                        <i class="bi bi-check-circle me-1"></i>Las contraseñas coinciden.
                    </p>
                </div>

                <div style="margin-top: 1.25rem;">
                    <button type="submit" class="auth-btn-primary success-btn" id="btnGuardar">
                        <span class="btn-spinner" id="spinnerReset"></span>
                        <span class="btn-label"><i class="bi bi-check2-shield me-2"></i>Guardar nueva contraseña</span>
                    </button>
                </div>

            </form>

            <div style="margin-top: 0.85rem;">
                <a href="<?=base_url?>storeuser/olvide" class="auth-btn-ghost">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Pedir otro código
                </a>
            </div>

        </div>
    </div>

</div><!-- /.auth-page-wrapper -->

<script>
// Solo dígitos en el campo de código
document.getElementById('codigoInput').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
});

// Toggle mostrar/ocultar contraseña
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Verificar coincidencia en tiempo real
function checkMatch() {
    const p1  = document.getElementById('passInput').value;
    const p2  = document.getElementById('passInput2').value;
    const err = document.getElementById('matchHint');
    const ok  = document.getElementById('matchOk');
    if (!p2) { err.style.display = 'none'; ok.style.display = 'none'; return; }
    if (p1 === p2) {
        err.style.display = 'none';
        ok.style.display  = 'block';
    } else {
        err.style.display = 'block';
        ok.style.display  = 'none';
    }
}

// Validar antes de enviar
function validateAndSubmit() {
    const p1 = document.getElementById('passInput').value;
    const p2 = document.getElementById('passInput2').value;
    if (p1 !== p2) {
        document.getElementById('matchHint').style.display = 'block';
        document.getElementById('passInput2').focus();
        return false;
    }
    const btn = document.getElementById('btnGuardar');
    btn.classList.add('loading');
    btn.disabled = true;
    return true;
}
</script>
