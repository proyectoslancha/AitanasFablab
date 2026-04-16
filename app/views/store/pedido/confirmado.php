<?php
// Clean the pedido session flag after reading, to prevent re-entry
$is_confirmed = (isset($_SESSION['pedido']) && $_SESSION['pedido'] == 'complete');
$pedido_id    = $pedido->id ?? null;
$pedido_total = $pedido->total ?? 0;
if (isset($_SESSION['pedido'])) unset($_SESSION['pedido']);
?>

<?php if($is_confirmed): ?>

<!-- ══ SUCCESS MODAL ══════════════════════════════════════════════════════════ -->
<style>
/* ── Overlay ── */
.confirm-overlay {
    position: fixed; inset: 0;
    background: rgba(10,10,20,0.65);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeInOverlay 0.35s ease;
}
@keyframes fadeInOverlay { from { opacity:0 } to { opacity:1 } }

/* ── Card ── */
.confirm-card {
    background: #fff;
    border-radius: 28px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.25);
    overflow: hidden;
    animation: slideUpCard 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}
@keyframes slideUpCard { from { opacity:0; transform:translateY(60px) scale(0.95) } to { opacity:1; transform:translateY(0) scale(1) } }

/* ── Close button ── */
.confirm-close {
    position: absolute;
    top: 16px; right: 20px;
    background: rgba(0,0,0,0.06);
    border: none;
    width: 34px; height: 34px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: #666;
    font-size: 1rem;
    transition: background 0.2s, transform 0.15s;
    z-index: 10;
}
.confirm-close:hover { background: rgba(0,0,0,0.12); transform: scale(1.1); }

/* ── Green Header Band ── */
.confirm-header {
    background: linear-gradient(135deg, var(--core-primary, #1a1a2e) 0%, var(--core-secondary, #e91e63) 100%);
    padding: 48px 32px 36px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.confirm-header::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(circle at 70% 30%, rgba(255,255,255,0.12) 0%, transparent 65%);
}

/* ── Animated Checkmark ── */
.confirm-check-wrap {
    width: 80px; height: 80px;
    background: rgba(255,255,255,0.18);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    animation: popCheck 0.5s 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
}
@keyframes popCheck { from { transform: scale(0); opacity:0 } to { transform: scale(1); opacity:1 } }

.confirm-check-wrap svg { animation: drawCheck 0.6s 0.5s ease both; }
@keyframes drawCheck { from { opacity:0; transform:scale(0.5) rotate(-20deg) } to { opacity:1; transform:scale(1) rotate(0deg) } }

.confirm-title {
    font-size: 1.6rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 6px;
    letter-spacing: -0.03em;
    position: relative;
}
.confirm-subtitle {
    font-size: 0.92rem;
    color: rgba(255,255,255,0.80);
    margin: 0;
    font-weight: 500;
    position: relative;
}

/* ── Confetti dots ── */
.confirm-header .dot {
    position: absolute;
    border-radius: 50%;
    opacity: 0.3;
    animation: float 4s ease-in-out infinite;
}
@keyframes float { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-14px) } }

/* ── Body ── */
.confirm-body { padding: 28px 32px 32px; }

/* ── Info Rows ── */
.confirm-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 24px;
}
.confirm-info-box {
    background: #f8f9fa;
    border-radius: 14px;
    padding: 14px 16px;
    border: 1px solid #eee;
}
.confirm-info-label {
    font-size: 0.72rem;
    color: #999;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 4px;
}
.confirm-info-value {
    font-size: 1rem;
    font-weight: 800;
    color: #111;
}
.confirm-info-value.accent { color: var(--core-secondary, #e91e63); }

/* ── Step Strip ── */
.confirm-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-bottom: 28px;
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 16px 12px;
    overflow: hidden;
}
.confirm-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    font-size: 0.68rem;
    font-weight: 700;
    color: #bbb;
    gap: 6px;
    text-align: center;
}
.confirm-step.done { color: var(--core-secondary, #e91e63); }
.confirm-step .step-icon {
    width: 32px; height: 32px;
    border-radius: 50%;
    border: 2px solid #e0e0e0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    background: #fff;
}
.confirm-step.done .step-icon {
    background: var(--core-secondary, #e91e63);
    border-color: var(--core-secondary, #e91e63);
    color: #fff;
}
.confirm-step-line {
    flex: 0 0 20px;
    height: 2px;
    background: #e0e0e0;
    border-radius: 2px;
    align-self: center;
    margin-top: -18px;
}

/* ── Action Buttons ── */
.confirm-actions { display: flex; flex-direction: column; gap: 10px; }
.confirm-btn-primary {
    display: block;
    width: 100%;
    background: var(--core-secondary, #e91e63);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 15px 24px;
    font-size: 1rem;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: filter 0.2s, transform 0.15s;
    font-family: inherit;
}
.confirm-btn-primary:hover { filter: brightness(0.9); transform: translateY(-1px); color: #fff; }

.confirm-btn-ghost {
    display: block;
    width: 100%;
    background: transparent;
    color: #666;
    border: 1.5px solid #e0e0e0;
    border-radius: 50px;
    padding: 13px 24px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: all 0.2s;
    font-family: inherit;
}
.confirm-btn-ghost:hover { border-color: #aaa; color: #333; }
</style>

<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-card">

        <!-- Close Button -->
        <button class="confirm-close" onclick="closeConfirmModal()" title="Cerrar">
            <i class="bi bi-x-lg"></i>
        </button>

        <!-- Header -->
        <div class="confirm-header">
            <!-- Decorative Dots -->
            <div class="dot" style="width:60px;height:60px;background:#fff;top:-20px;left:-10px;animation-delay:0s;"></div>
            <div class="dot" style="width:30px;height:30px;background:#fff;top:10px;right:30px;animation-delay:1.2s;"></div>
            <div class="dot" style="width:20px;height:20px;background:#fff;bottom:10px;left:40px;animation-delay:2.1s;"></div>

            <!-- Checkmark -->
            <div class="confirm-check-wrap">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <h1 class="confirm-title">¡Pedido Confirmado!</h1>
            <p class="confirm-subtitle">Gracias por tu compra, ya estamos preparando tu pedido 🎉</p>
        </div>

        <!-- Body -->
        <div class="confirm-body">

            <!-- Order ID & Total -->
            <?php if($pedido_id): ?>
            <div class="confirm-info-grid">
                <div class="confirm-info-box">
                    <div class="confirm-info-label">Nº de Pedido</div>
                    <div class="confirm-info-value accent">#<?= str_pad($pedido_id, 4, '0', STR_PAD_LEFT) ?></div>
                </div>
                <div class="confirm-info-box">
                    <div class="confirm-info-label">Total Pagado</div>
                    <div class="confirm-info-value accent">S/ <?= number_format($pedido_total, 2) ?></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Mini Status Stepper -->
            <div class="confirm-steps">
                <div class="confirm-step done">
                    <div class="step-icon"><i class="bi bi-receipt-cutoff"></i></div>
                    Confirmado
                </div>
                <div class="confirm-step-line"></div>
                <div class="confirm-step">
                    <div class="step-icon"><i class="bi bi-tools"></i></div>
                    Procesando
                </div>
                <div class="confirm-step-line"></div>
                <div class="confirm-step">
                    <div class="step-icon"><i class="bi bi-truck"></i></div>
                    Enviado
                </div>
                <div class="confirm-step-line"></div>
                <div class="confirm-step">
                    <div class="step-icon"><i class="bi bi-house-check-fill"></i></div>
                    Entregado
                </div>
            </div>

            <!-- Actions -->
            <div class="confirm-actions">
                <a href="<?= base_url ?>storeorder/mis_pedidos" class="confirm-btn-primary">
                    <i class="bi bi-bag-check me-2"></i>Ver mis pedidos
                </a>
                <a href="<?= base_url ?>storeproduct/index" class="confirm-btn-ghost" onclick="closeConfirmModal(); return false;" id="btnGoToCatalog">
                    <i class="bi bi-grid me-2"></i>Seguir comprando
                </a>
            </div>

        </div><!-- /body -->
    </div><!-- /card -->
</div><!-- /overlay -->

<script>
function closeConfirmModal() {
    const overlay = document.getElementById('confirmOverlay');
    if (!overlay) return;
    overlay.style.transition = 'opacity 0.3s ease';
    overlay.style.opacity = '0';
    overlay.style.pointerEvents = 'none';
    setTimeout(() => {
        window.location.href = '<?= base_url ?>storeproduct/index';
    }, 320);
}

// Close when clicking the dark overlay background (not the card)
document.getElementById('confirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeConfirmModal();
});

// Keyboard Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeConfirmModal();
});

// "Seguir comprando" button → close + redirect
document.getElementById('btnGoToCatalog').addEventListener('click', function(e) {
    e.preventDefault();
    closeConfirmModal();
});
</script>

<?php else: ?>
<!-- Already consumed or invalid -->
<script>window.location.href = '<?= base_url ?>storeproduct/index';</script>
<?php endif; ?>
