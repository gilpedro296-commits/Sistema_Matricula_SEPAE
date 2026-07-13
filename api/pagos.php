<?php
/**
 * API REST - Pagos
 * CRUD completo
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getConnection();

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("
                SELECT p.*, m.codigo as matricula_codigo,
                    CONCAT(e.nombres, ' ', e.apellidos) as estudiante_nombre,
                    c.nombre as curso_nombre
                FROM pagos p
                JOIN matriculas m ON p.matricula_id = m.id
                JOIN estudiantes e ON m.estudiante_id = e.id
                JOIN cursos c ON m.curso_id = c.id
                WHERE p.id = ?");
            $stmt->execute([$_GET['id']]);
            jsonResponse($stmt->fetch() ?: ['error' => 'No encontrado']);
        } else {
            $search = $_GET['search'] ?? '';
            $estado = $_GET['estado'] ?? '';
            $cursoId = $_GET['curso_id'] ?? '';
            $desde = $_GET['desde'] ?? '';
            $hasta = $_GET['hasta'] ?? '';

            $sql = "SELECT p.*, m.codigo as matricula_codigo,
                    CONCAT(e.nombres, ' ', e.apellidos) as estudiante_nombre,
                    c.nombre as curso_nombre, e.whatsapp
                FROM pagos p
                JOIN matriculas m ON p.matricula_id = m.id
                JOIN estudiantes e ON m.estudiante_id = e.id
                JOIN cursos c ON m.curso_id = c.id
                WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND (p.codigo_recibo LIKE ? OR e.nombres LIKE ? OR e.apellidos LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            if ($estado) {
                $sql .= " AND p.estado = ?";
                $params[] = $estado;
            }
            if ($cursoId) {
                $sql .= " AND c.id = ?";
                $params[] = $cursoId;
            }
            if ($desde) {
                $sql .= " AND p.fecha_vencimiento >= ?";
                $params[] = $desde;
            }
            if ($hasta) {
                $sql .= " AND p.fecha_vencimiento <= ?";
                $params[] = $hasta;
            }

            $sql .= " ORDER BY p.fecha_vencimiento ASC, p.id DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $pagos = $stmt->fetchAll();

            // KPIs
            $cobrado = $pdo->query("SELECT COALESCE(SUM(monto), 0) FROM pagos WHERE estado = 'Pagado' AND MONTH(fecha_pago) = MONTH(CURRENT_DATE) AND YEAR(fecha_pago) = YEAR(CURRENT_DATE)")->fetchColumn();
            $porCobrar = $pdo->query("SELECT COALESCE(SUM(monto), 0) FROM pagos WHERE estado IN ('Pendiente', 'Vencido')")->fetchColumn();
            $waEnviados = $pdo->query("SELECT COUNT(*) FROM notificaciones_wa WHERE tipo = 'Recordatorio'")->fetchColumn();

            jsonResponse([
                'data' => $pagos,
                'kpis' => [
                    'cobrado' => $cobrado,
                    'por_cobrar' => $porCobrar,
                    'wa_recordatorios' => $waEnviados
                ]
            ]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            jsonResponse(['error' => 'Datos inválidos'], 400);
        }

        try {
            $recCode = 'REC-' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
            $stmt = $pdo->prepare("INSERT INTO pagos (codigo_recibo, matricula_id, concepto, monto, estado, metodo, fecha_pago, fecha_vencimiento) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $recCode,
                $data['matricula_id'],
                $data['concepto'],
                $data['monto'],
                $data['estado'] ?? 'Pendiente',
                $data['metodo'] ?? '',
                $data['fecha_pago'] ?? null,
                $data['fecha_vencimiento'] ?? null
            ]);
            jsonResponse(['success' => true, 'id' => $pdo->lastInsertId(), 'message' => 'Pago registrado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['id'])) {
            jsonResponse(['error' => 'ID requerido'], 400);
        }

        try {
            $stmt = $pdo->prepare("UPDATE pagos SET estado=?, metodo=?, fecha_pago=? WHERE id=?");
            $stmt->execute([
                $data['estado'],
                $data['metodo'] ?? null,
                $data['estado'] === 'Pagado' ? date('Y-m-d') : null,
                $data['id']
            ]);

            // Si se pagó, actualizar matrícula a Confirmada
            if ($data['estado'] === 'Pagado') {
                $pago = $pdo->prepare("SELECT matricula_id FROM pagos WHERE id = ?");
                $pago->execute([$data['id']]);
                $pagoData = $pago->fetch();
                if ($pagoData) {
                    $pdo->prepare("UPDATE matriculas SET estado = 'Confirmada' WHERE id = ?")
                        ->execute([$pagoData['matricula_id']]);
                }
            }

            jsonResponse(['success' => true, 'message' => 'Pago actualizado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) jsonResponse(['error' => 'ID requerido'], 400);

        try {
            $pdo->prepare("DELETE FROM pagos WHERE id = ?")->execute([$id]);
            jsonResponse(['success' => true, 'message' => 'Pago eliminado']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;
}
