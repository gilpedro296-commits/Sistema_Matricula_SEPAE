<?php
require_once __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - SEPAE</title>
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
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-header h2 {
            color: var(--sidebar-bg);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h2>Recuperar Acceso</h2>
            <p style="font-size:0.9rem; color:var(--text-secondary)">Ingresa tu nombre de usuario para recibir un enlace de recuperación.</p>
        </div>
        
        <form id="recoverForm">
            <div class="form-group">
                <label>Nombre de Usuario</label>
                <input type="text" id="usuario" class="form-control" required placeholder="Ej: admin">
            </div>
            <button type="submit" id="btnRecover" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                Enviar Enlace
            </button>
            <div style="text-align: center; margin-top: 20px;">
                <a href="login.php" style="font-size: 0.85rem; color: var(--text-secondary); text-decoration: none;">← Volver al login</a>
            </div>
        </form>

        <div id="statusMsg" style="display:none; margin-top:15px; text-align:center; font-size:0.85rem; padding:15px; border-radius:var(--radius-sm);"></div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
    <script>
        document.getElementById('recoverForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const usuario = document.getElementById('usuario').value;
            const btn = document.getElementById('btnRecover');
            const statusMsg = document.getElementById('statusMsg');

            btn.disabled = true;
            btn.textContent = 'Procesando...';
            statusMsg.style.display = 'none';

            const response = await apiRequest('auth.php?action=recover_request', 'POST', { usuario: usuario });

            if (response && response.success) {
                statusMsg.className = 'info-banner success';
                statusMsg.innerHTML = `<strong>¡Simulación de correo!</strong><br><br>Se ha generado un token. En un sistema real, este enlace llegaría a tu email:<br><br><a href="${response.link}" style="color:var(--color-success); font-weight:700">Restablecer Contraseña Aquí</a>`;
                statusMsg.style.display = 'block';
                document.getElementById('recoverForm').style.display = 'none';
            } else {
                statusMsg.className = 'info-banner warning';
                statusMsg.textContent = response ? response.error : 'Error de conexión';
                statusMsg.style.display = 'block';
                btn.disabled = false;
                btn.textContent = 'Enviar Enlace';
            }
        });
    </script>
</body>
</html>
