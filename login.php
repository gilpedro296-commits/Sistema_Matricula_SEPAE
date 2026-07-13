<?php
require_once __DIR__ . '/config/database.php';

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SEPAE</title>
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
            animation: fadeIn 0.5s ease;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: var(--sidebar-bg);
            font-size: 2rem;
            margin-bottom: 5px;
        }
        .login-header p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        .login-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <img src="<?= BASE_URL ?>/IMAGENES/logo_Sepae.jpg" alt="SEPAE Logo" style="max-height: 80px; margin-bottom: 10px;">
            <p>Sistema de Matrículas</p>
        </div>
        
        <form id="loginForm">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" id="usuario" class="form-control" required placeholder="admin">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" id="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                Ingresar al Sistema
            </button>
            <div style="text-align: center; margin-top: 15px;">
                <a href="recuperar.php" style="font-size: 0.85rem; color: var(--sidebar-active); text-decoration: none;">¿Olvidaste tu contraseña?</a>
            </div>
        </form>

        <div id="loginError" style="display:none; margin-top:15px; text-align:center; color:var(--color-danger); font-size:0.85rem; padding:10px; background:var(--color-danger-bg); border-radius:var(--radius-sm);"></div>

        <div class="login-footer">
            &copy; 2026 SEPAE - Centro de Certificación en TI
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= time() ?>"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const usuario = document.getElementById('usuario').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('loginError');

            errorDiv.style.display = 'none';
            
            const response = await apiRequest('auth.php?action=login', 'POST', { usuario, password });

            if (response && response.success) {
                window.location.href = '<?= BASE_URL ?>/pages/dashboard.php';
            } else {
                errorDiv.textContent = response ? response.error : 'Error de conexión';
                errorDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>
