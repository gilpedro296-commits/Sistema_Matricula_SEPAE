<?php
/**
 * API REST - Docentes
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getConnection();

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM docentes WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            jsonResponse($stmt->fetch() ?: ['error' => 'No encontrado']);
        } else {
            $search = $_GET['search'] ?? '';
            $sql = "SELECT * FROM docentes WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND (nombres LIKE ? OR apellidos LIKE ? OR especialidad LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }

            $sql .= " ORDER BY apellidos ASC, nombres ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            jsonResponse(['data' => $stmt->fetchAll()]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) jsonResponse(['error' => 'Datos inválidos'], 400);

        try {
            $stmt = $pdo->prepare("INSERT INTO docentes (nombres, apellidos, especialidad, whatsapp, correo, estado) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['nombres'],
                $data['apellidos'],
                $data['especialidad'] ?? '',
                $data['whatsapp'] ?? '',
                $data['correo'] ?? '',
                $data['estado'] ?? 'Activo'
            ]);
            jsonResponse(['success' => true, 'id' => $pdo->lastInsertId(), 'message' => 'Docente registrado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data || !isset($data['id'])) jsonResponse(['error' => 'ID requerido'], 400);

        try {
            $stmt = $pdo->prepare("UPDATE docentes SET nombres=?, apellidos=?, especialidad=?, whatsapp=?, correo=?, estado=? WHERE id=?");
            $stmt->execute([
                $data['nombres'],
                $data['apellidos'],
                $data['especialidad'],
                $data['whatsapp'],
                $data['correo'],
                $data['estado'],
                $data['id']
            ]);
            jsonResponse(['success' => true, 'message' => 'Docente actualizado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);

        try {
            $pdo->prepare("DELETE FROM docentes WHERE id = ?")->execute([$id]);
            jsonResponse(['success' => true, 'message' => 'Docente eliminado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;
}
