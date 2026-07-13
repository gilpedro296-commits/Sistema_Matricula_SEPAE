<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'nueva-matricula.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Nueva Matrícula</h2>
        <div class="header-right">
            <span class="header-badge wa-active"><span class="dot"></span> WA Listo</span>
        </div>
    </div>

    <!-- Stepper -->
    <div class="stepper" id="stepper">
        <button class="step-btn active" data-step="1">1. Estudiante</button>
        <button class="step-btn" data-step="2">2. Programa</button>
        <button class="step-btn" data-step="3">3. Pago</button>
        <button class="step-btn" data-step="4">4. Confirmar</button>
    </div>

    <div class="card" id="formCard">
        <!-- Paso 1: Estudiante -->
        <div id="step1" class="step-content">
            <h3 class="card-title"><span class="icon">👥</span> Datos del Estudiante</h3>
            <div class="search-bar" style="margin-bottom: 20px;">
                <div class="search-input-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="studentSearch" placeholder="Buscar por DNI o nombre...">
                </div>
                <button type="button" id="btnSearchStudent" class="btn btn-outline">Buscar</button>
                <button type="button" id="btnNewStudent" class="btn btn-info">Nuevo +</button>
            </div>

            <div id="studentResults" class="student-results-grid" style="display:none; margin-bottom: 20px;">
                <!-- Resultados de búsqueda -->
            </div>

            <div id="selectedStudentInfo" class="info-banner info" style="display:none;">
                <span>👤 Estudiante seleccionado: <strong id="selectedStudentName">--</strong></span>
            </div>

            <form id="newStudentForm" style="display:none;">
                <div class="form-row">
                    <div class="form-group">
                        <label>DNI</label>
                        <input type="text" name="dni" class="form-control" required maxlength="8" pattern="\d{8}" inputmode="numeric" placeholder="8 dígitos">
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="+51 999999999" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="correo" class="form-control">
                </div>
                <button type="button" id="btnSaveStudent" class="btn btn-success">Guardar Estudiante</button>
            </form>

            <div class="modal-footer" style="padding-top:20px; border-top:1px solid var(--border-light)">
                <button class="btn btn-primary" onclick="nextStep(2)" id="next1" disabled>Siguiente →</button>
            </div>
        </div>

        <!-- Paso 2: Programa -->
        <div id="step2" class="step-content" style="display:none;">
            <h3 class="card-title"><span class="icon">📚</span> Seleccionar Programa</h3>
            
            <div id="courseList" class="content-grid">
                <!-- Cargado dinámicamente -->
                <div class="spinner"></div>
            </div>

            <div id="iaRecommendation" class="ia-card-mini animate-in" style="display:none; margin-top:15px">
                <div class="ia-card-header">
                    <span class="ia-icon">🤖</span>
                    <strong>Recomendaciones IA</strong>
                </div>
                <div id="iaRecList" class="ia-rec-list">
                    <!-- Cargado dinámicamente -->
                </div>
            </div>

            <div class="modal-footer" style="padding-top:20px; border-top:1px solid var(--border-light); margin-top:20px;">
                <button class="btn btn-outline" onclick="prevStep(1)">← Anterior</button>
                <button class="btn btn-primary" onclick="nextStep(3)" id="next2" disabled>Siguiente →</button>
            </div>
        </div>

        <!-- Paso 3: Pago -->
        <div id="step3" class="step-content" style="display:none;">
            <h3 class="card-title"><span class="icon">💰</span> Modalidad y Pago</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Modalidad de Pago</label>
                    <select id="modalidadPago" class="form-control">
                        <option value="Pago total">Pago total al contado</option>
                        <option value="2 cuotas">2 cuotas mensuales</option>
                        <option value="3 cuotas">3 cuotas mensuales</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Método de Pago</label>
                    <select id="metodoPago" class="form-control">
                        <option value="Yape / Plin">Yape / Plin</option>
                        <option value="Transferencia">Transferencia Bancaria</option>
                        <option value="Efectivo">Efectivo</option>
                    </select>
                </div>
            </div>

            <div class="info-banner success" id="pagoSummary" style="margin-top:20px;">
                <div style="display:flex; justify-content:space-between; width:100%">
                    <span>Monto Total: <strong id="pagoTotal">--</strong></span>
                    <span>Cuotas: <strong id="pagoCuotas">--</strong></span>
                </div>
            </div>

            <div style="margin-top:24px;">
                <h4 style="font-size:0.9rem; margin-bottom:12px;">Notificaciones</h4>
                <div class="toggle-group">
                    <span class="toggle-label">Enviar confirmación WhatsApp</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked id="notifyConfirm">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="toggle-group">
                    <span class="toggle-label">Activar recordatorios de pago</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked id="notifyReminder">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            <div class="modal-footer" style="padding-top:20px; border-top:1px solid var(--border-light); margin-top:20px;">
                <button class="btn btn-outline" onclick="prevStep(2)">← Anterior</button>
                <button class="btn btn-primary" onclick="nextStep(4)">Siguiente →</button>
            </div>
        </div>

        <!-- Paso 4: Confirmar -->
        <div id="step4" class="step-content" style="display:none;">
            <h3 class="card-title"><span class="icon">✅</span> Resumen de Matrícula</h3>
            
            <div class="summary-list card" style="background:var(--bg-main); border:none;">
                <li><span class="label">Estudiante:</span> <span class="value" id="resumenEstudiante">--</span></li>
                <li><span class="label">Curso:</span> <span class="value" id="resumenCurso">--</span></li>
                <li><span class="label">Horario:</span> <span class="value" id="resumenHorario">--</span></li>
                <li><span class="label">Modalidad Pago:</span> <span class="value" id="resumenModPago">--</span></li>
                <li><span class="label">Método Pago:</span> <span class="value" id="resumenMetPago">--</span></li>
                <li><span class="label">Monto a pagar:</span> <span class="value success" id="resumenMonto">--</span></li>
            </div>

            <div class="info-banner info" style="margin-top:20px;">
                <span>✨ Al hacer clic en "Confirmar Matrícula", se generará automáticamente el código y la ficha PDF.</span>
            </div>

            <div class="modal-footer" style="padding-top:20px; border-top:1px solid var(--border-light); margin-top:20px;">
                <button class="btn btn-outline" onclick="prevStep(3)">← Anterior</button>
                <button class="btn btn-success" id="btnConfirmar" style="padding:12px 30px">🚀 Confirmar Matrícula</button>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
