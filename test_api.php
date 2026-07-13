<?php
require_once 'config/database.php';
$pdo = getConnection();
$desde = '2024-01-01';
$hasta = '2026-12-31';

echo "Testing Reportes API...
";
$porPrograma = $pdo->query("
    SELECT c.nombre, c.color, COUNT(m.id) as total_matriculas,
           COALESCE(SUM(p2.total_pagado), 0) as ingresos
    FROM cursos c
    LEFT JOIN matriculas m ON c.id = m.curso_id AND m.fecha BETWEEN '$desde' AND '$hasta'
    LEFT JOIN (
        SELECT matricula_id, SUM(monto) as total_pagado
        FROM pagos WHERE estado = 'Pagado'
        GROUP BY matricula_id
    ) p2 ON m.id = p2.matricula_id
    WHERE c.estado = 'Activo'
    GROUP BY c.id, c.nombre, c.color
    ORDER BY total_matriculas DESC
")->fetchAll();

echo "Programs found: " . count($porPrograma) . "
";
foreach($porPrograma as $p) {
    echo "- {$p['nombre']}: {$p['total_matriculas']} mat, {$p['ingresos']} ingresos
";
}

$totalMat = $pdo->query("SELECT COUNT(*) FROM matriculas WHERE fecha BETWEEN '$desde' AND '$hasta'")->fetchColumn();
echo "Total Matriculas: $totalMat
";
?>
