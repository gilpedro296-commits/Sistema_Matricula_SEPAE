<?php
require_once __DIR__ . '/config/database.php';
$token = $_GET['token'] ?? '';

$pdo = getConnection();
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

$valid = $user ? true : false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - SEPAE</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--sidebar-bg);
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header" style="text-align:center; margin-bottom:25px;">
            <h2>Nueva Contraseña</h2>
        </div>
        
        <?php if ($valid): ?>
        <form id="resetForm">
            <input type="hidden" id="token" value="<?= htmlspecialchars($token) ?>">
            <div class="form-group">
                <label>Nueva Contraseña</label>
                <input type="password" id="new_password" class="form-control" required placeholder="Mínimo 6 caracteres">
            </div>
            <div class="form-group">
                <label>Confirmar Contraseña</label>
                <input type="password" id="confirm_password" class="form-control" required placeholder="Repite la contraseña">
            </div>
            <button type="submit" id="btnReset" class="btn btn-success" style="width: 100%; padding: 12px; margin-top: 10px;">
                Actualizar Contraseña
            </button>
        </form>
        <?php else: ?>
        <div class="info-banner warning">
            El enlace de recuperación es inválido o ha expirado. Por favor, solicita uno nuevo.
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="recuperar.php" class="btn btn-outline" style="width:100%">Solicitar Nuevo Enlace</a>
        </div>
        <?php endif; ?>

        <div id="statusMsg" style="display:none; margin-top:15px; text-align:center; font-size:0.85rem; padding:15px; border-radius:var(--radius-sm);"></div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
    <script>
        if (document.getElementById('resetForm')) {
            document.getElementById('resetForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const token = document.getElementById('token').value;
                const new_password = document.getElementById('new_password').value;
                const confirm_password = document.getElementById('confirm_password').value;
                const statusMsg = document.getElementById('statusMsg');

                if (new_password.length < 6) {
                    statusMsg.textContent = 'La contraseña debe tener al menos 6 caracteres';
                    statusMsg.className = 'info-banner warning';
                    statusMsg.style.display = 'block';
                    return;
                }

                if (new_password !== confirm_password) {
                    statusMsg.textContent = 'Las contraseñas no coinciden';
                    statusMsg.className = 'info-banner warning';
                    statusMsg.style.display = 'block';
                    return;
                }

                const response = await apiRequest('auth.php?action=reset_password', 'POST', { token, password: new_password });

                if (response && response.success) {
                    statusMsg.className = 'info-banner success';
                    statusMsg.textContent = '¡Contraseña actualizada! Redirigiendo al login...';
                    statusMsg.style.display = 'block';
                    document.getElementById('resetForm').style.display = 'none';
                    setTimeout(() => window.location.href = 'login.php', 2000);
                } else {
                    statusMsg.className = 'info-banner warning';
                    statusMsg.textContent = response ? response.error : 'Error de conexión';
                    statusMsg.style.display = 'block';
                }
            });
        }
    </script>
</body>
</html>
