<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'dashboard.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h2>Dashboard principal</h2>
        <div class="header-right">
            <button class="btn btn-sm btn-info" onclick="runAutomation()" style="margin-right:10px">🤖 Procesar Autom.</button>
            <span class="header-date" id="headerDate">Mayo 2026</span>
            <span class="header-badge wa-active"><span class="dot"></span> WA Activo</span>
            <span class="header-badge alerts"><span class="dot"></span> <span id="alertCount">3</span> alertas</span>
            <button class="notification-bell" title="Notificaciones" id="btnNotificaciones" style="position:relative">
                🔔
                <span style="position:absolute; top:-5px; right:-5px; background:red; color:white; border-radius:50%; width:16px; height:16px; font-size:10px; line-height:16px; text-align:center;">3</span>
            </button>
        </div>
    </div>
    
    <!-- Panel de Notificaciones Oculto -->
    <div id="notificationsPanel" style="display:none; position:absolute; right:30px; top:80px; width:300px; background:white; box-shadow:var(--shadow-lg); border-radius:var(--radius-md); z-index:100; border:1px solid #e2e8f0;">
        <div style="padding:15px; border-bottom:1px solid #e2e8f0; font-weight:bold;">Notificaciones Pendientes</div>
        <div style="padding:15px; font-size:0.85rem;" id="notificationsList">
            <div style="margin-bottom:10px; border-bottom:1px solid #f1f5f9; padding-bottom:10px;">
                <div style="color:var(--color-danger); font-weight:bold;">⚠️ Alerta de IA</div>
                <div>Hay 3 alumnos en riesgo alto de deserción.</div>
            </div>
            <div style="margin-bottom:10px; border-bottom:1px solid #f1f5f9; padding-bottom:10px;">
                <div style="color:var(--color-warning); font-weight:bold;">💰 Pagos Pendientes</div>
                <div>Tienes recibos vencidos que requieren atención.</div>
            </div>
            <div>
                <div style="color:var(--color-info); font-weight:bold;">🤖 Automatización</div>
                <div>Se recomiendan enviar mensajes por WhatsApp hoy.</div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-grid" id="kpiGrid">
        <div class="kpi-card">
            <div class="kpi-label">Matrículas este mes</div>
            <div class="kpi-value" id="kpiMatriculas">--</div>
            <div class="kpi-sub up" id="kpiMatSub">↑ calculando...</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Estudiantes activos</div>
            <div class="kpi-value" id="kpiEstudiantes">--</div>
            <div class="kpi-sub neutral" id="kpiEstSub">↑ cargando...</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">WA enviados hoy</div>
            <div class="kpi-value" id="kpiWA">--</div>
            <div class="kpi-sub up" id="kpiWASub">🟢 Entrega --%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Pagos pendientes</div>
            <div class="kpi-value danger" id="kpiPagos">--</div>
            <div class="kpi-sub danger" id="kpiPagosSub">Requieren atención</div>
        </div>
    </div>

    <!-- Content Grid Row 1 -->
    <div class="content-grid">
        <!-- Gráfico de Ocupación -->
        <div class="card">
            <div class="card-title">📊 Distribución de Matrículas</div>
            <div style="height: 250px; position: relative;">
                <canvas id="matriculaChart"></canvas>
            </div>
        </div>

        <!-- Últimas matrículas -->
        <div class="card">
            <div class="card-title" style="display:flex; justify-content:space-between; align-items:center;">
                <span>📋 Últimas matrículas</span>
                <div class="sort-controls">
                    <button class="btn-icon" onclick="sortDashboardMatriculas('ASC')" title="Más antiguas primero">↑</button>
                    <button class="btn-icon" onclick="sortDashboardMatriculas('DESC')" title="Más recientes primero">↓</button>
                </div>
            </div>
            <table class="data-table">
                <thead id="matHeader">
                    <tr>
                        <th style="cursor:pointer" onclick="sortDashboardMatriculasBy('e.nombres')">Estudiante</th>
                        <th style="cursor:pointer" onclick="sortDashboardMatriculasBy('c.nombre')">Curso</th>
                        <th style="cursor:pointer" onclick="sortDashboardMatriculasBy('m.fecha')">Estado</th>
                    </tr>
                </thead>
                <tbody id="ultimasMatriculas">
                    <tr><td colspan="3" style="text-align:center;padding:20px"><div class="spinner"></div></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Content Grid Row 2 -->
    <div class="content-grid">
        <!-- WhatsApp envíos recientes -->
        <div class="card">
            <div class="card-title">💬 WhatsApp – envíos recientes</div>
            <div id="waRecientes">
                <div style="text-align:center;padding:20px"><div class="spinner"></div></div>
            </div>
        </div>

        <!-- Alertas IA -->
        <div class="card">
            <div class="card-title">🤖 Alertas IA</div>
            <div id="alertasIA">
                <div style="text-align:center;padding:20px"><div class="spinner"></div></div>
            </div>
        </div>
    </div>

    <!-- Content Grid Row 3 -->
    <div class="content-grid">
        <!-- Cursos - ocupación -->
        <div class="card" style="grid-column: span 2;">
            <div class="card-title" style="display:flex; justify-content:space-between; align-items:center;">
                <span>📊 Cursos – ocupación</span>
                <div class="sort-controls">
                    <button class="btn-icon" onclick="sortDashboardCursos('inscritos', 'DESC')" title="Más llenos">↓</button>
                    <button class="btn-icon" onclick="sortDashboardCursos('inscritos', 'ASC')" title="Más vacíos">↑</button>
                </div>
            </div>
            <div id="cursosOcupacion" class="content-grid" style="margin-bottom:0; border:none; padding:0">
                <!-- Se cargará aquí la lista de cursos -->
                <div style="text-align:center;padding:20px"><div class="spinner"></div></div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
