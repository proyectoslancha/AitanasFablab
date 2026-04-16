<?php
    $conf_auth = new StoreConfig();
    $empresa_auth = $conf_auth->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <title><?= htmlspecialchars($empresa_auth->nombre_empresa ?? 'Aitanas Fablab') ?> — Recuperar Acceso</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: #F8F9FC;
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(37,99,235,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(124,58,237,0.05) 0%, transparent 55%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Auth Topbar ── */
        .auth-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            z-index: 100;
        }

        .auth-logo-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .auth-logo-link img {
            height: 36px;
            object-fit: contain;
        }

        .auth-logo-text {
            font-weight: 800;
            font-size: 1.1rem;
            color: #0A0F1C;
            letter-spacing: -0.02em;
        }

        /* ── Main wrapper ── */
        .auth-page-wrapper {
            width: 100%;
            max-width: 480px;
            margin-top: 80px; /* clearance from fixed topbar */
            padding-bottom: 2rem;
        }

        /* ── Card ── */
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow:
                0 1px 3px rgba(0,0,0,0.04),
                0 8px 32px rgba(0,0,0,0.08),
                0 0 0 1px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .auth-card-header {
            padding: 2rem 2rem 1.25rem;
            text-align: center;
        }

        .auth-card-body {
            padding: 0 2rem 2rem;
        }

        /* ── Step pill ── */
        .auth-step-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #EFF6FF;
            color: #2563EB;
            border-radius: 100px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 4px 12px;
            margin-bottom: 0.75rem;
        }

        .auth-icon-ring {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            color: #2563EB;
            box-shadow: 0 4px 16px rgba(37,99,235,0.15);
        }

        .auth-icon-ring.success {
            background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%);
            color: #16A34A;
            box-shadow: 0 4px 16px rgba(22,163,74,0.15);
        }

        .auth-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0A0F1C;
            letter-spacing: -0.03em;
            margin-bottom: 0.2rem;
        }

        .auth-subtitle {
            font-size: 0.85rem;
            color: #6B7280;
            line-height: 1.5;
        }

        /* ── Inputs ── */
        .auth-input-group {
            margin-bottom: 0.8rem;
        }

        .auth-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        .auth-input {
            width: 100%;
            padding: 0.85rem 1rem;
            background: #F9FAFB;
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            color: #111827;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            outline: none;
        }

        .auth-input:focus {
            border-color: #2563EB;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.1);
        }

        .auth-input.code-input {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.25em;
            padding: 0.6rem;
            border-radius: 14px;
        }

        .auth-input.code-input:focus {
            box-shadow: 0 0 0 4px rgba(37,99,235,0.12);
        }

        /* ── Buttons ── */
        .auth-btn-primary {
            width: 100%;
            padding: 0.9rem;
            background: #0A0F1C;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(10,15,28,0.2);
        }

        .auth-btn-primary:hover {
            background: #1C2540;
            box-shadow: 0 4px 16px rgba(10,15,28,0.3);
            transform: translateY(-1px);
        }

        .auth-btn-primary:active { transform: translateY(0); }

        .auth-btn-primary.success-btn {
            background: #16A34A;
            box-shadow: 0 2px 8px rgba(22,163,74,0.2);
        }

        .auth-btn-primary.success-btn:hover {
            background: #15803D;
            box-shadow: 0 4px 16px rgba(22,163,74,0.3);
        }

        .auth-btn-ghost {
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            color: #6B7280;
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .auth-btn-ghost:hover {
            border-color: #D1D5DB;
            background: #F9FAFB;
            color: #374151;
        }

        /* ── Alerts ── */
        .auth-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            line-height: 1.4;
        }

        .auth-alert i { flex-shrink: 0; font-size: 1rem; margin-top: 1px; }

        .auth-alert.error   { background: #FEF2F2; color: #DC2626; }
        .auth-alert.success { background: #F0FDF4; color: #16A34A; }
        .auth-alert.warning { background: #FFFBEB; color: #D97706; }
        .auth-alert.info    { background: #EFF6FF; color: #2563EB; }

        /* ── Dev code badge ── */
        .dev-code-box {
            background: #FFFBEB;
            border: 2px dashed #FCD34D;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .dev-code-box .dev-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #92400E;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .dev-code-box .dev-code {
            font-size: 2.4rem;
            font-weight: 800;
            letter-spacing: 0.35em;
            color: #B45309;
            font-variant-numeric: tabular-nums;
        }

        .dev-code-box .dev-note {
            font-size: 0.75rem;
            color: #92400E;
            opacity: 0.7;
            margin-top: 0.3rem;
        }

        /* ── Divider ── */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0.85rem 0;
            color: #D1D5DB;
            font-size: 0.8rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E5E7EB;
        }

        /* ── Footer note ── */
        .auth-page-footer {
            text-align: center;
            font-size: 0.8rem;
            color: #9CA3AF;
            margin-top: 2rem;
        }

        .auth-page-footer a {
            color: #6B7280;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-page-footer a:hover { color: #2563EB; }

        /* ── Hint text ── */
        .auth-hint {
            font-size: 0.8rem;
            color: #9CA3AF;
            margin-top: 0.4rem;
        }

        /* ── Spinner ── */
        @keyframes spin { to { transform: rotate(360deg); } }

        .btn-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .auth-btn-primary.loading .btn-spinner { display: inline-block; }
        .auth-btn-primary.loading .btn-label   { display: none; }

    </style>
</head>
<body>

<!-- ── Topbar con solo el logo ── -->
<header class="auth-topbar">
    <a href="<?=base_url?>" class="auth-logo-link">
        <?php
        $auth_logo = $empresa_auth->logo ?? '';
        if(!empty($auth_logo)):
            $auth_logo_src = (strpos($auth_logo, 'http') === 0) ? $auth_logo : base_url . 'assets/img/logo/' . $auth_logo;
        ?>
            <img src="<?= htmlspecialchars($auth_logo_src) ?>" alt="Logo">
        <?php endif; ?>
        <span class="auth-logo-text"><?= htmlspecialchars($empresa_auth->nombre_empresa ?? 'Aitanas Fablab') ?></span>
    </a>
</header>