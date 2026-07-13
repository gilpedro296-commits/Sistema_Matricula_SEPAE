<?php
/**
 * API REST - Cursos
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getConnection();

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT c.*, d.nombres as docente_nombres, d.apellidos as docente_apellidos 
                                   FROM cursos c 
                                   LEFT JOIN docentes d ON c.docente_id = d.id 
                                   WHERE c.id = ?");
            $stmt->execute([$_GET['id']]);
            jsonResponse($stmt->fetch() ?: ['error' => 'No encontrado']);
        } else {
            $search = $_GET['search'] ?? '';
            $orderBy = $_GET['sort'] ?? 'c.nombre';
            $orderDir = $_GET['order'] ?? 'ASC';
            
            $allowedSort = ['c.nombre', 'c.precio', 'c.cupos_disponibles', 'c.created_at', 'inscritos'];
            if (!in_array($orderBy, $allowedSort)) $orderBy = 'c.nombre';
            if (!in_array(strtoupper($orderDir), ['ASC', 'DESC'])) $orderDir = 'ASC';

            $sql = "SELECT c.*, 
                    (c.cupos_total - c.cupos_disponibles) as inscritos,
                    CONCAT(d.nombres, ' ', d.apellidos) as docente_nombre
                FROM cursos c 
                LEFT JOIN docentes d ON c.docente_id = d.id
                WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND (c.nombre LIKE ? OR d.nombres LIKE ? OR d.apellidos LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }

            $sql .= " ORDER BY $orderBy $orderDir";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $cursos = $stmt->fetchAll();
            jsonResponse(['data' => $cursos]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) jsonResponse(['error' => 'Datos inválidos'], 400);

        try {
            $stmt = $pdo->prepare("INSERT INTO cursos (nombre, horario, modalidad, duracion, cupos_total, cupos_disponibles, precio, color, docente_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['nombre'], $data['horario'] ?? '', $data['modalidad'] ?? 'Presencial',
                $data['duracion'] ?? '', $data['cupos_total'] ?? 20, $data['cupos_total'] ?? 20,
                $data['precio'], $data['color'] ?? '#2563eb', $data['docente_id'] ?? null
            ]);
            jsonResponse(['success' => true, 'id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data || !isset($data['id'])) jsonResponse(['error' => 'ID requerido'], 400);

        try {
            $stmt = $pdo->prepare("UPDATE cursos SET nombre=?, horario=?, modalidad=?, duracion=?, cupos_total=?, precio=?, color=?, docente_id=? WHERE id=?");
            $stmt->execute([
                $data['nombre'], $data['horario'], $data['modalidad'],
                $data['duracion'], $data['cupos_total'], $data['precio'],
                $data['color'] ?? '#2563eb', $data['docente_id'] ?? null, $data['id']
            ]);
            jsonResponse(['success' => true, 'message' => 'Curso actualizado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);

        try {
            // Verificar si hay matrículas asociadas
            $check = $pdo->prepare("SELECT COUNT(*) FROM matriculas WHERE curso_id = ?");
            $check->execute([$id]);
            if ($check->fetchColumn() > 0) {
                jsonResponse(['error' => 'No se puede eliminar un curso con matrículas activas.'], 400);
            }

            $pdo->prepare("DELETE FROM cursos WHERE id = ?")->execute([$id]);
            jsonResponse(['success' => true, 'message' => 'Curso eliminado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;
}
