<?php
/**
 * API REST - Estudiantes
 * CRUD completo
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getConnection();

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Obtener un estudiante por ID
            $stmt = $pdo->prepare("SELECT e.*, 
                (SELECT COUNT(*) FROM matriculas WHERE estudiante_id = e.id) as total_cursos
                FROM estudiantes e WHERE e.id = ?");
            $stmt->execute([$_GET['id']]);
            $est = $stmt->fetch();
            jsonResponse($est ?: ['error' => 'No encontrado']);
        } else {
            // Listar todos
            $search = $_GET['search'] ?? '';
            $estado = $_GET['estado'] ?? '';

            $sql = "SELECT e.*, 
                (SELECT COUNT(*) FROM matriculas WHERE estudiante_id = e.id) as total_cursos
                FROM estudiantes e WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND (e.nombres LIKE ? OR e.apellidos LIKE ? OR e.dni LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            if ($estado) {
                $sql .= " AND e.estado = ?";
                $params[] = $estado;
            }

            $sql .= " ORDER BY e.fecha_registro DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $estudiantes = $stmt->fetchAll();

            // Total count
            $countStmt = $pdo->query("SELECT COUNT(*) FROM estudiantes");
            $total = $countStmt->fetchColumn();

            jsonResponse(['data' => $estudiantes, 'total' => $total]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            jsonResponse(['error' => 'Datos inválidos'], 400);
        }

        // Validación de DNI
        if (!preg_match('/^\d{8}$/', $data['dni'])) {
            jsonResponse(['error' => 'El DNI debe tener exactamente 8 dígitos'], 400);
        }

        // Validación de WhatsApp
        $wa = str_replace(' ', '', $data['whatsapp'] ?? '');
        if (!preg_match('/^\+\d{1,4}\d{9}$/', $wa)) {
            jsonResponse(['error' => 'Formato de WhatsApp inválido (+[cod]999999999)'], 400);
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO estudiantes (dni, nombres, apellidos, correo, whatsapp, estado) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['dni'],
                $data['nombres'],
                $data['apellidos'],
                $data['correo'] ?? '',
                $data['whatsapp'] ?? '',
                $data['estado'] ?? 'Activo'
            ]);
            
            $id = $pdo->lastInsertId();
            jsonResponse(['success' => true, 'id' => $id, 'message' => 'Estudiante registrado']);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                jsonResponse(['error' => 'El DNI ya está registrado'], 400);
            }
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['id'])) {
            jsonResponse(['error' => 'ID requerido'], 400);
        }

        // Validación de DNI
        if (isset($data['dni']) && !preg_match('/^\d{8}$/', $data['dni'])) {
            jsonResponse(['error' => 'El DNI debe tener exactamente 8 dígitos'], 400);
        }

        // Validación de WhatsApp
        if (isset($data['whatsapp'])) {
            $wa = str_replace(' ', '', $data['whatsapp']);
            if (!preg_match('/^\+\d{1,4}\d{9}$/', $wa)) {
                jsonResponse(['error' => 'Formato de WhatsApp inválido (+[cod]999999999)'], 400);
            }
        }

        try {
            $stmt = $pdo->prepare("UPDATE estudiantes SET dni=?, nombres=?, apellidos=?, correo=?, whatsapp=?, estado=? WHERE id=?");
            $stmt->execute([
                $data['dni'],
                $data['nombres'],
                $data['apellidos'],
                $data['correo'] ?? '',
                $data['whatsapp'] ?? '',
                $data['estado'] ?? 'Activo',
                $data['id']
            ]);
            jsonResponse(['success' => true, 'message' => 'Estudiante actualizado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            jsonResponse(['error' => 'ID requerido'], 400);
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE id = ?");
            $stmt->execute([$id]);
            jsonResponse(['success' => true, 'message' => 'Estudiante eliminado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;
}
