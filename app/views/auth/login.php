<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aitanas Fablab</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Tech-Corporate base */
            background-color: #0A0F1C; 
            background-image: radial-gradient(circle at top right, rgba(37, 99, 235, 0.15) 0%, transparent 40%);
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .login-header {
            border-radius: 16px 16px 0 0;
            padding: 30px;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="card card-login bg-white">
    
    <div class="text-center login-header">
        <h3 class="fw-bold mb-1 text-uppercase tracking-wider" style="color: #0A0F1C;">
            <span style="color: #2563EB;">Aitanas</span> Fablab
        </h3>
        <small class="text-muted fw-bold" style="letter-spacing: 1px;">PORTAL DE GESTIÓN</small>
    </div>

    <div class="p-4 p-md-5 pt-4">
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center py-2 mb-4" role="alert" style="border-radius: 8px;">
                <small class="fw-bold">Correo o contraseña incorrectos</small>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/auth/acceder" method="POST">
    <?= Utils::csrfField(); ?>
            <div class="mb-4">
                <label class="form-label fw-bold text-muted small text-uppercase">Correo Electrónico</label>
                <input type="email" name="correo" class="form-control form-control-lg bg-light border-0" 
                       placeholder="admin@aitanasfablab.com" required autofocus style="border-radius: 8px;">
            </div>
            <div class="mb-4 pb-2">
                <div class="d-flex justify-content-between">
                    <label class="form-label fw-bold text-muted small text-uppercase">Contraseña</label>
                    <a href="#" class="text-decoration-none small fw-bold" style="color: #2563EB;">¿Olvidaste?</a>
                </div>
                <input type="password" name="password" class="form-control form-control-lg bg-light border-0" 
                       placeholder="••••••••" required style="border-radius: 8px;">
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg fw-bold" style="background-color: #2563EB; border: none; border-radius: 8px;">
                    ACCEDER AL SISTEMA
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>