<?php
/**
 * API REST - Matrículas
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
                SELECT m.*, 
                    e.nombres, e.apellidos, e.dni, e.correo, e.whatsapp,
                    c.nombre as curso_nombre, c.horario, c.modalidad, c.duracion, 
                    c.cupos_total, c.cupos_disponibles, c.precio
                FROM matriculas m
                JOIN estudiantes e ON m.estudiante_id = e.id
                JOIN cursos c ON m.curso_id = c.id
                WHERE m.id = ?");
            $stmt->execute([$_GET['id']]);
            $mat = $stmt->fetch();
            jsonResponse($mat ?: ['error' => 'No encontrada']);
        } elseif (isset($_GET['codigo'])) {
            $stmt = $pdo->prepare("
                SELECT m.*, 
                    e.nombres, e.apellidos, e.dni, e.correo, e.whatsapp,
                    c.nombre as curso_nombre, c.horario, c.modalidad, c.duracion, 
                    c.cupos_total, c.cupos_disponibles, c.precio
                FROM matriculas m
                JOIN estudiantes e ON m.estudiante_id = e.id
                JOIN cursos c ON m.curso_id = c.id
                WHERE m.codigo = ?");
            $stmt->execute([$_GET['codigo']]);
            $mat = $stmt->fetch();
            jsonResponse($mat ?: ['error' => 'No encontrada']);
        } else {
            // Listar todas
            $search = $_GET['search'] ?? '';
            $estado = $_GET['estado'] ?? '';
            $limit = $_GET['limit'] ?? 50;

            $sql = "SELECT m.*, 
                    CONCAT(e.nombres, ' ', e.apellidos) as estudiante_nombre,
                    e.dni, e.whatsapp,
                    c.nombre as curso_nombre
                FROM matriculas m
                JOIN estudiantes e ON m.estudiante_id = e.id
                JOIN cursos c ON m.curso_id = c.id
                WHERE 1=1";
            $params = [];

            if ($search) {
                $sql .= " AND (m.codigo LIKE ? OR e.nombres LIKE ? OR e.apellidos LIKE ? OR c.nombre LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            if ($estado) {
                $sql .= " AND m.estado = ?";
                $params[] = $estado;
            }

            $orderBy = $_GET['sort'] ?? 'm.fecha';
            $orderDir = $_GET['order'] ?? 'DESC';
            
            // Whitelist for security
            $allowedSort = ['m.fecha', 'm.codigo', 'e.nombres', 'c.nombre', 'm.id'];
            if (!in_array($orderBy, $allowedSort)) $orderBy = 'm.fecha';
            if (!in_array(strtoupper($orderDir), ['ASC', 'DESC'])) $orderDir = 'DESC';

            $sql .= " ORDER BY $orderBy $orderDir LIMIT " . (int)$limit;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $matriculas = $stmt->fetchAll();

            // Total
            $countStmt = $pdo->query("SELECT COUNT(*) FROM matriculas");
            $total = $countStmt->fetchColumn();

            // Estadísticas de pagos por matrícula
            foreach ($matriculas as &$mat) {
                $pStmt = $pdo->prepare("SELECT estado FROM pagos WHERE matricula_id = ? ORDER BY id ASC LIMIT 1");
                $pStmt->execute([$mat['id']]);
                $pagoInfo = $pStmt->fetch();
                $mat['pago_estado'] = $pagoInfo ? $pagoInfo['estado'] : 'Sin pagar';
            }

            jsonResponse(['data' => $matriculas, 'total' => $total]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            jsonResponse(['error' => 'Datos inválidos'], 400);
        }

        try {
            $pdo->beginTransaction();

            // Generar código de matrícula
            $codeStmt = $pdo->query("SELECT COUNT(*) + 1 as next_id FROM matriculas");
            $nextId = $codeStmt->fetch()['next_id'];
            $codigo = 'MAT-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

            // Verificar si ya existe el código
            $checkStmt = $pdo->prepare("SELECT id FROM matriculas WHERE codigo = ?");
            $checkStmt->execute([$codigo]);
            if ($checkStmt->fetch()) {
                $codigo = 'MAT-' . str_pad($nextId + rand(1, 100), 3, '0', STR_PAD_LEFT);
            }

            // Insertar matrícula
            $stmt = $pdo->prepare("INSERT INTO matriculas 
                (codigo, estudiante_id, curso_id, fecha, estado, modalidad_pago, metodo_pago, 
                 enviar_confirmacion, recordatorio_pago, enviar_ficha_wa) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $codigo,
                $data['estudiante_id'],
                $data['curso_id'],
                $data['fecha'] ?? date('Y-m-d'),
                $data['estado'] ?? 'Nueva',
                $data['modalidad_pago'] ?? '',
                $data['metodo_pago'] ?? '',
                $data['enviar_confirmacion'] ?? 1,
                $data['recordatorio_pago'] ?? 1,
                $data['enviar_ficha_wa'] ?? 1
            ]);

            $matriculaId = $pdo->lastInsertId();

            // Actualizar cupos del curso
            $pdo->prepare("UPDATE cursos SET cupos_disponibles = cupos_disponibles - 1 WHERE id = ? AND cupos_disponibles > 0")
                ->execute([$data['curso_id']]);

            // Crear pagos según modalidad
            $curso = $pdo->prepare("SELECT precio, nombre FROM cursos WHERE id = ?");
            $curso->execute([$data['curso_id']]);
            $cursoData = $curso->fetch();
            
            if ($cursoData) {
                $modalidad = $data['modalidad_pago'] ?? '';
                $numCuotas = 1;
                
                if (preg_match('/(\d+) cuota/i', $modalidad, $matches)) {
                    $numCuotas = (int)$matches[1];
                }

                $montoCuota = round($cursoData['precio'] / $numCuotas, 2);
                
                for ($i = 1; $i <= $numCuotas; $i++) {
                    $recCode = 'REC-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
                    $vencimiento = date('Y-m-d', strtotime("+ " . ($i - 1) . " month"));
                    
                    $pdo->prepare("INSERT INTO pagos (codigo_recibo, matricula_id, concepto, monto, estado, metodo, fecha_vencimiento)
                        VALUES (?, ?, ?, ?, 'Pendiente', ?, ?)")
                        ->execute([
                            $recCode,
                            $matriculaId,
                            "Cuota $i/$numCuotas - " . $cursoData['nombre'],
                            $montoCuota,
                            $data['metodo_pago'] ?? '',
                            $vencimiento
                        ]);
                }
            }

            // Enviar confirmación automática (Simulado - inserta en notificaciones_wa)
            if ($data['enviar_confirmacion'] ?? 1) {
                $estStmt = $pdo->prepare("SELECT nombres, whatsapp FROM estudiantes WHERE id = ?");
                $estStmt->execute([$data['estudiante_id']]);
                $est = $estStmt->fetch();

                $mensaje = "Hola " . $est['nombres'] . ", tu matrícula en " . $cursoData['nombre'] . " fue confirmada. Código: " . $codigo . ". ¡Bienvenido a SEPAE!";
                
                $pdo->prepare("INSERT INTO notificaciones_wa (estudiante_id, tipo, mensaje, estado) VALUES (?, 'Confirmacion', ?, 'Pendiente')")
                    ->execute([$data['estudiante_id'], $mensaje]);
            }

            $pdo->commit();
            jsonResponse(['success' => true, 'id' => $matriculaId, 'codigo' => $codigo, 'message' => 'Matrícula registrada']);
        } catch (PDOException $e) {
            $pdo->rollBack();
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['id'])) {
            jsonResponse(['error' => 'ID requerido'], 400);
        }

        try {
            $stmt = $pdo->prepare("UPDATE matriculas SET estado=?, observaciones=? WHERE id=?");
            $stmt->execute([
                $data['estado'] ?? 'Nueva',
                $data['observaciones'] ?? '',
                $data['id']
            ]);
            jsonResponse(['success' => true, 'message' => 'Matrícula actualizada']);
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
            // Restore cupos
            $mat = $pdo->prepare("SELECT curso_id FROM matriculas WHERE id = ?");
            $mat->execute([$id]);
            $matData = $mat->fetch();
            if ($matData) {
                $pdo->prepare("UPDATE cursos SET cupos_disponibles = cupos_disponibles + 1 WHERE id = ?")
                    ->execute([$matData['curso_id']]);
            }

            $stmt = $pdo->prepare("DELETE FROM matriculas WHERE id = ?");
            $stmt->execute([$id]);
            jsonResponse(['success' => true, 'message' => 'Matrícula eliminada']);
        } catch (PDOException $e) {
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;
}
