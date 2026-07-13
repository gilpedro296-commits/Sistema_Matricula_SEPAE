<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'pagos.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Control de Pagos</h2>
    </div>

    <!-- KPIs de Pagos -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Cobrado este mes</div>
            <div class="kpi-value money" id="kpiCobrado">--</div>
            <div class="kpi-sub up">↑ Meta 85%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Por cobrar (Total)</div>
            <div class="kpi-value danger" id="kpiPorCobrar">--</div>
            <div class="kpi-sub danger">Pendiente de gestión</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">WA recordatorios hoy</div>
            <div class="kpi-value" id="kpiWARecordatorios">--</div>
            <div class="kpi-sub neutral">Programados para hoy</div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar" style="flex-wrap: wrap; gap: 10px;">
            <div class="search-input-wrap" style="flex: 2; min-width: 250px;">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Buscar por recibo o estudiante...">
            </div>
            
            <select id="filterCurso" class="filter-select" style="flex: 1; min-width: 150px;">
                <option value="">Todos los cursos</option>
                <!-- Cargado dinámicamente -->
            </select>

            <select id="filterEstado" class="filter-select" style="flex: 1; min-width: 150px;">
                <option value="">Todos los estados</option>
                <option value="Pagado">Pagado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Vencido">Vencido</option>
            </select>

            <div style="display: flex; gap: 5px; align-items: center; flex: 1; min-width: 250px;">
                <input type="date" id="filterDesde" class="form-control" title="Desde">
                <span>-</span>
                <input type="date" id="filterHasta" class="form-control" title="Hasta">
            </div>

            <button id="btnSearch" class="btn btn-primary">Filtrar</button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="card-title">
            <span class="icon">💰</span> Listado de Cobros
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Recibo</th>
                        <th>Estudiante</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="pagosTableBody">
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px"><div class="spinner"></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Pago -->
<div class="modal-overlay" id="modalPago">
    <div class="modal">
        <div class="modal-header">
            <h3>Registrar Pago</h3>
            <button class="modal-close" onclick="closeModal('modalPago')">×</button>
        </div>
        <div id="pagoDetails" style="margin-bottom:20px">
            <!-- Cargado dinámicamente -->
        </div>
        <form id="pagoForm">
            <input type="hidden" name="id" id="pagoId">
            <div class="form-group">
                <label>Método de Pago</label>
                <select name="metodo" class="form-control">
                    <option value="Yape">Yape</option>
                    <option value="Plin">Plin</option>
                    <option value="Transferencia">Transferencia</option>
                    <option value="Efectivo">Efectivo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Fecha de Pago</label>
                <input type="date" name="fecha_pago" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
        </form>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modalPago')">Cancelar</button>
            <button class="btn btn-success" id="btnConfirmarPago">Confirmar Pago ✅</button>
        </div>
    </div>
</div>

<!-- Contenedor de Renderizado PDF (Oculto pero renderizable) -->
<div id="pdfRenderContainerRecibo" style="height: 0; overflow: hidden; position: absolute; z-index: -1; pointer-events: none;">
    <div id="receiptTemplate" style="width:500px; padding:40px; font-family:'Segoe UI', Arial, sans-serif; background:white; color:#1a1a2e;">
        <!-- Encabezado -->
        <div style="display:flex; align-items:center; gap:15px; padding-bottom:12px; border-bottom:3px solid #1a3a5c; margin-bottom:20px;">
        <div style="width:50px; height:50px; background:linear-gradient(135deg, #1a3a5c, #2563eb); border-radius:10px; display:flex; align-items:center; justify-content:center; color:white; font-weight:900; font-size:1.1rem; flex-shrink:0;">S</div>
        <div style="flex:1;">
            <h2 style="margin:0; font-size:1.1rem; color:#1a3a5c;">SEPAE – Centro de Certificación en TI</h2>
            <p style="margin:2px 0 0; font-size:0.7rem; color:#64748b;">Av. España 1520, Trujillo | RUC: 20123456789</p>
        </div>
    </div>

    <!-- Título -->
    <div style="text-align:center; margin-bottom:20px; padding:10px; background:#f0f9ff; border-radius:8px; border:1px solid #bae6fd;">
        <h3 style="margin:0; font-size:1rem; color:#0369a1; letter-spacing:2px;">RECIBO DE PAGO</h3>
    </div>

    <!-- Info del recibo -->
    <table style="width:100%; border-collapse:collapse; font-size:0.85rem; margin-bottom:20px;">
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:35%;">Nro. de Recibo</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700; color:#1a3a5c;" id="rect_numero"></td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Fecha de Pago</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="rect_fecha"></td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Estudiante</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700;" id="rect_estudiante"></td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Cód. Matrícula</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="rect_matricula"></td>
        </tr>
    </table>

    <!-- Detalle del pago -->
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <span style="background:#059669; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">DETALLE DEL PAGO</span>
        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
    </div>
    <table style="width:100%; border-collapse:collapse; font-size:0.85rem; margin-bottom:20px;">
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:35%;">Concepto</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="rect_concepto"></td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Método de Pago</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="rect_metodo"></td>
        </tr>
        <tr>
            <td style="padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; font-weight:700; color:#166534;">TOTAL PAGADO</td>
            <td style="padding:8px 12px; border:1px solid #bbf7d0; background:#f0fdf4; font-weight:800; color:#166534; font-size:1.1rem;" id="rect_monto"></td>
        </tr>
    </table>

    <!-- Estado -->
    <div style="text-align:center; padding:10px; border:2px dashed #059669; border-radius:8px; background:#f0fdf4; margin-bottom:20px;">
        <span style="color:#059669; font-weight:700; font-size:0.8rem; letter-spacing:1px;">✅ PAGO REGISTRADO EXITOSAMENTE</span>
    </div>

    <!-- Pie -->
    <div style="text-align:center; font-size:0.65rem; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:10px;">
        <p style="margin:0;">Comprobante generado electrónicamente por el Sistema de Matrículas SEPAE</p>
        <p style="margin:3px 0 0;">¡Gracias por su preferencia!</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
