<?php
/**
 * API REST - Automatización de Notificaciones
 * Este script procesa recordatorios automáticos
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getConnection();
$action = $_GET['action'] ?? 'procesar';

switch ($action) {
    case 'procesar':
        $results = [
            'recordatorios' => 0,
            'confirmaciones' => 0,
            'nuevos_cursos' => 0
        ];

        try {
            $pdo->beginTransaction();

            // 1. Procesar Recordatorios de Pago (Pagos pendientes con vencimiento pronto o vencidos)
            $pagosPendientes = $pdo->query("
                SELECT p.*, e.nombres, e.whatsapp, e.id as estudiante_id
                FROM pagos p
                JOIN matriculas m ON p.matricula_id = m.id
                JOIN estudiantes e ON m.estudiante_id = e.id
                WHERE p.estado IN ('Pendiente', 'Vencido', 'Sin pagar')
                AND p.fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
                AND NOT EXISTS (
                    SELECT 1 FROM notificaciones_wa n 
                    WHERE n.estudiante_id = e.id 
                    AND n.tipo = 'Recordatorio' 
                    AND DATE(n.fecha_envio) = CURDATE()
                )
            ")->fetchAll();

            foreach ($pagosPendientes as $pago) {
                $mensaje = "Hola " . $pago['nombres'] . ", recordatorio de pago pendiente: " . $pago['concepto'] . " por S/. " . $pago['monto'] . ". Vence el " . date('d/m/Y', strtotime($pago['fecha_vencimiento'])) . ".";
                
                $pdo->prepare("INSERT INTO notificaciones_wa (estudiante_id, tipo, mensaje, estado) VALUES (?, 'Recordatorio', ?, 'Pendiente')")
                    ->execute([$pago['estudiante_id'], $mensaje]);
                
                $results['recordatorios']++;
            }

            // 2. Procesar Confirmaciones pendientes (si las hay)
            // Esto ya se hace en matriculas.php, pero podríamos tener una cola

            // 3. Recomendaciones de Nuevos Cursos (IA)
            // Seleccionar estudiantes activos que no se han matriculado en el último mes
            $estudiantesParaPromo = $pdo->query("
                SELECT e.id, e.nombres, e.whatsapp
                FROM estudiantes e
                WHERE e.estado = 'Activo'
                AND NOT EXISTS (
                    SELECT 1 FROM notificaciones_wa n 
                    WHERE n.estudiante_id = e.id 
                    AND n.tipo = 'Nuevo curso' 
                    AND n.fecha_envio > DATE_SUB(NOW(), INTERVAL 15 DAY)
                )
                ORDER BY RAND() LIMIT 5
            ")->fetchAll();

            foreach ($estudiantesParaPromo as $est) {
                // Simular recomendación IA
                $cursoSugerido = $pdo->query("SELECT nombre FROM cursos WHERE estado = 'Activo' ORDER BY RAND() LIMIT 1")->fetchColumn();
                if ($cursoSugerido) {
                    $mensaje = "¡Hola " . $est['nombres'] . "! Tenemos un nuevo curso de " . $cursoSugerido . " que coincide con tu perfil. ¡Cupos limitados!";
                    $pdo->prepare("INSERT INTO notificaciones_wa (estudiante_id, tipo, mensaje, estado) VALUES (?, 'Nuevo curso', ?, 'Pendiente')")
                        ->execute([$est['id'], $mensaje]);
                    $results['nuevos_cursos']++;
                }
            }

            $pdo->commit();
            jsonResponse(['success' => true, 'results' => $results, 'message' => 'Proceso de automatización completado']);

        } catch (PDOException $e) {
            $pdo->rollBack();
            jsonResponse(['error' => $e->getMessage()], 500);
        }
        break;

    case 'stats':
        $stats = $pdo->query("
            SELECT tipo, COUNT(*) as total, 
            COUNT(CASE WHEN estado = 'Entregado' THEN 1 END) as entregados,
            COUNT(CASE WHEN estado = 'Pendiente' THEN 1 END) as pendientes
            FROM notificaciones_wa
            GROUP BY tipo
        ")->fetchAll();
        jsonResponse($stats);
        break;
}
