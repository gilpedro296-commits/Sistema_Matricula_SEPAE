<?php
/**
 * API REST - Autenticación
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getConnection();

// Detectar acción de múltiples fuentes
$action = $_GET['action'] ?? $_POST['action'] ?? 'login';

// Obtener datos de todas las fuentes posibles (JSON, POST, GET)
$json = json_decode(file_get_contents('php://input'), true) ?? [];
$data = array_merge($_GET, $_POST, $json);

switch ($action) {
    case 'login':
        // Extraer credenciales con nombres alternativos si fuera necesario
        $user_val = $data['usuario'] ?? null;
        $pass_val = $data['password'] ?? null;

        if (!$user_val || !$pass_val) {
            $method = $_SERVER['REQUEST_METHOD'];
            $keys = implode(', ', array_keys($data));
            jsonResponse([
                'error' => "Credenciales no detectadas. Por favor, limpia la caché de tu navegador (Ctrl+F5).",
                'debug' => "Método: $method, Campos: $keys"
            ], 400);
        }

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$user_val]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass_val, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol'];
            
            jsonResponse(['success' => true, 'message' => 'Login exitoso']);
        } else {
            jsonResponse(['error' => 'Usuario o contraseña incorrectos'], 401);
        }
        break;

    case 'logout':
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Sesión cerrada']);
        break;

    case 'check':
        if (isset($_SESSION['user_id'])) {
            jsonResponse([
                'logged_in' => true,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'nombre' => $_SESSION['user_name'],
                    'rol' => $_SESSION['user_role']
                ]
            ]);
        } else {
            jsonResponse(['logged_in' => false]);
        }
        break;

    case 'recover_request':
        if (!$data || !isset($data['usuario'])) {
            $keys = $data ? implode(', ', array_keys($data)) : 'ninguno';
            jsonResponse(['error' => 'Usuario requerido. Datos recibidos: ' . $keys], 400);
        }

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->execute([$data['usuario']]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $update = $pdo->prepare("UPDATE usuarios SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $update->execute([$token, $expires, $user['id']]);

            // Simulation: In a real app, send an email. Here we return the link.
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $link = "$protocol://$_SERVER[HTTP_HOST]" . BASE_URL . "/restablecer.php?token=$token";
            
            jsonResponse(['success' => true, 'link' => $link]);
        } else {
            jsonResponse(['error' => 'Usuario no encontrado'], 404);
        }
        break;

    case 'reset_password':
        if (!$data || !isset($data['token']) || !isset($data['password'])) {
            jsonResponse(['error' => 'Datos insuficientes'], 400);
        }

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE reset_token = ? AND reset_expires > NOW()");
        $stmt->execute([$data['token']]);
        $user = $stmt->fetch();

        if ($user) {
            $newPass = password_hash($data['password'], PASSWORD_BCRYPT);
            $update = $pdo->prepare("UPDATE usuarios SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
            $update->execute([$newPass, $user['id']]);
            jsonResponse(['success' => true, 'message' => 'Contraseña actualizada']);
        } else {
            jsonResponse(['error' => 'Token inválido o expirado'], 400);
        }
        break;
}
