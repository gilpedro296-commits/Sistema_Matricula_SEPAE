<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'reportes.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<style>
@media print {
    body { background: white; color: black; }
    .sidebar, .header, .page-header button, .search-bar, .export-buttons, .card-title, .kpi-sub { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none; border: 1px solid #ddd; margin-bottom: 20px; page-break-inside: avoid; }
    canvas { max-width: 100% !important; height: auto !important; }
}
</style>

<main class="main-content" id="reportesContainer">
    <div class="page-header">
        <h2>Reportes y Estadísticas</h2>
        <div class="header-right">
            <button class="btn btn-outline" onclick="window.print()">
                <span>🖨️</span> Imprimir Reporte
            </button>
        </div>
    </div>

    <!-- Filtros de Reporte -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar">
            <div class="form-group" style="margin-bottom:0">
                <label>Desde</label>
                <input type="date" id="fechaDesde" class="filter-select" value="<?= date('Y-01-01') ?>">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label>Hasta</label>
                <input type="date" id="fechaHasta" class="filter-select" value="<?= date('Y-12-31') ?>">
            </div>
            <button id="btnFiltrar" class="btn btn-primary" style="align-self: flex-end;">Generar Reporte</button>
        </div>
    </div>

    <!-- KPIs de Reporte -->
    <div class="kpi-grid" id="reportKpis">
        <div class="kpi-card">
            <div class="kpi-label">Total Matrículas</div>
            <div class="kpi-value" id="totalMatriculas">--</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Ingresos Totales</div>
            <div class="kpi-value money" id="ingresosTotales">--</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">WA Enviados</div>
            <div class="kpi-value" id="waEnviados">--</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Tasa Retención</div>
            <div class="kpi-value" id="tasaRetencion">--%</div>
        </div>
    </div>

    <div class="content-grid">
        <!-- Gráfico de Programas (Chart.js) -->
        <div class="card">
            <div class="card-title">📊 Ingresos por Programa</div>
            <div style="height: 300px; position: relative;">
                <canvas id="ingresosChartCanvas"></canvas>
            </div>
        </div>

        <!-- KPIs del Sistema -->
        <div class="card">
            <div class="card-title">⚙️ KPIs de Operación</div>
            <div class="kpi-list">
                <div class="kpi-list-item">
                    <div class="kpi-list-icon" style="background:var(--color-success-bg);color:var(--color-success)">✓</div>
                    <div class="kpi-list-label">Entrega WhatsApp</div>
                    <div class="kpi-list-val" id="kpiEntregaWA">--%</div>
                </div>
                <div class="kpi-list-item">
                    <div class="kpi-list-icon" style="background:var(--color-ia-bg);color:var(--color-ia)">🤖</div>
                    <div class="kpi-list-label">Precisión IA</div>
                    <div class="kpi-list-val" id="kpiPrecisionIA">--%</div>
                </div>
                <div class="kpi-list-item">
                    <div class="kpi-list-icon" style="background:var(--color-info-bg);color:var(--color-info)">📄</div>
                    <div class="kpi-list-label">Fichas Generadas</div>
                    <div class="kpi-list-val" id="kpiFichas">--</div>
                </div>
                <div class="kpi-list-item">
                    <div class="kpi-list-icon" style="background:var(--color-warning-bg);color:var(--color-warning)">⚡</div>
                    <div class="kpi-list-label">Tiempo Prom. Matrícula</div>
                    <div class="kpi-list-val" id="kpiTiempo">-- min</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de exportación -->
    <div class="card" style="text-align: center;">
        <h3 class="card-title" style="justify-content: center;">Exportar datos detallados</h3>
        <div class="export-buttons">
            <div class="export-btn" id="btnExportExcel">
                <span class="export-icon">📊</span>
                <span class="export-label">Excel (XLSX)</span>
            </div>
            <div class="export-btn" id="btnExportPDF">
                <span class="export-icon">📄</span>
                <span class="export-label">PDF Detallado</span>
            </div>
            <div class="export-btn" id="btnExportWA">
                <span class="export-icon">💬</span>
                <span class="export-label">Enviar por WA</span>
            </div>
        </div>
    </div>
</main>

<!-- Plantilla de Renderizado PDF (Posicionada fuera de pantalla para asegurar renderizado) -->
<div id="reportPDFTemplate" style="position: absolute; left: -9999px; top: 0; width: 650px; padding: 40px; font-family: 'Segoe UI', Arial, sans-serif; background: white; color: #1a1a2e; visibility: visible; opacity: 1;">
    <!-- Encabezado -->
    <div style="display:flex; align-items:center; gap:15px; padding-bottom:12px; border-bottom:3px solid #1a3a5c; margin-bottom:15px;">
        <div style="width:40px; height:40px; background:linear-gradient(135deg, #1a3a5c, #2563eb); border-radius:8px; display:flex; align-items:center; justify-content:center; color:white; font-weight:900; font-size:1rem; flex-shrink:0;">S</div>
        <div style="flex:1;">
            <h2 style="margin:0; font-size:1rem; color:#1a3a5c;">SEPAE – Centro de Certificación en TI</h2>
            <p style="margin:0; font-size:0.65rem; color:#64748b;">Reporte de Gestión Académica y Financiera</p>
        </div>
        <div style="text-align:right;">
            <div style="font-size:0.65rem; color:#64748b;" id="rpt_periodo"></div>
            <div style="font-size:0.6rem; color:#94a3b8;" id="rpt_generado"></div>
        </div>
    </div>

    <!-- Título -->
    <div style="text-align:center; margin-bottom:15px;">
        <h3 style="margin:0; font-size:0.9rem; color:#1a3a5c; letter-spacing:1px; text-transform:uppercase; border-bottom:1px dashed #cbd5e1; padding-bottom:8px;">Reporte Detallado de Estadísticas</h3>
    </div>

    <!-- KPIs Resumen -->
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <span style="background:#1a3a5c; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">RESUMEN GENERAL</span>
        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
    </div>
    <table style="width:100%; border-collapse:collapse; font-size:0.85rem; margin-bottom:25px;">
        <tr>
            <td style="padding:10px; background:#f0f9ff; border:1px solid #bae6fd; text-align:center; width:25%;">
                <div style="font-size:1.3rem; font-weight:800; color:#0369a1;" id="rpt_matriculas">--</div>
                <div style="font-size:0.7rem; color:#475569;">Total Matrículas</div>
            </td>
            <td style="padding:10px; background:#f0fdf4; border:1px solid #bbf7d0; text-align:center; width:25%;">
                <div style="font-size:1.3rem; font-weight:800; color:#166534;" id="rpt_ingresos">--</div>
                <div style="font-size:0.7rem; color:#475569;">Ingresos Totales</div>
            </td>
            <td style="padding:10px; background:#fefce8; border:1px solid #fde68a; text-align:center; width:25%;">
                <div style="font-size:1.3rem; font-weight:800; color:#a16207;" id="rpt_wa">--</div>
                <div style="font-size:0.7rem; color:#475569;">WA Enviados</div>
            </td>
            <td style="padding:10px; background:#fdf2f8; border:1px solid #fbcfe8; text-align:center; width:25%;">
                <div style="font-size:1.3rem; font-weight:800; color:#be185d;" id="rpt_retencion">--</div>
                <div style="font-size:0.7rem; color:#475569;">Tasa Retención</div>
            </td>
        </tr>
    </table>

    <!-- Tabla por programa -->
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <span style="background:#2563eb; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">INGRESOS POR PROGRAMA</span>
        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
    </div>
    <table style="width:100%; border-collapse:collapse; font-size:0.82rem; margin-bottom:25px;">
        <thead>
            <tr>
                <th style="padding:8px 12px; background:#1a3a5c; color:white; text-align:left; font-weight:600;">Programa</th>
                <th style="padding:8px 12px; background:#1a3a5c; color:white; text-align:center; font-weight:600;">Matrículas</th>
                <th style="padding:8px 12px; background:#1a3a5c; color:white; text-align:right; font-weight:600;">Ingresos (S/.)</th>
            </tr>
        </thead>
        <tbody id="rpt_programas_body">
        </tbody>
        <tfoot>
            <tr>
                <td style="padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; font-weight:700; color:#166534;">TOTAL</td>
                <td style="padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; text-align:center; font-weight:700; color:#166534;" id="rpt_total_mat">--</td>
                <td style="padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; text-align:right; font-weight:700; color:#166534;" id="rpt_total_ing">--</td>
            </tr>
        </tfoot>
    </table>

    <!-- KPIs de Operación -->
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <span style="background:#059669; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">KPIs DE OPERACIÓN</span>
        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
    </div>
    <table style="width:100%; border-collapse:collapse; font-size:0.85rem; margin-bottom:20px;">
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:50%;">Entrega WhatsApp</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700;" id="rpt_kpi_wa">--</td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Precisión IA</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700;" id="rpt_kpi_ia">--</td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Fichas Generadas</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700;" id="rpt_kpi_fichas">--</td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Tiempo Prom. Matrícula</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700;" id="rpt_kpi_tiempo">--</td>
        </tr>
    </table>

    <!-- Pie -->
    <div style="text-align:center; font-size:0.65rem; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:10px;">
        <p style="margin:0;">Documento generado electrónicamente por el Sistema de Matrículas SEPAE</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
