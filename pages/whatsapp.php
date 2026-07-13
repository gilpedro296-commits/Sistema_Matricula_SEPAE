<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'whatsapp.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Notificaciones WhatsApp</h2>
        <div class="header-right">
            <span class="header-badge wa-active"><span class="dot"></span> API Conectada</span>
        </div>
    </div>

    <div class="content-grid" style="grid-template-columns: 1fr 400px;">
        <!-- Panel de Mensajería -->
        <div class="card">
            <h3 class="card-title">🚀 Envío de Mensajes</h3>
            
            <div class="form-group">
                <label>Tipo de Notificación</label>
                <select id="msgTipo" class="form-control">
                    <option value="Manual">Mensaje Manual</option>
                    <option value="Confirmacion">Confirmación de Matrícula</option>
                    <option value="Recordatorio">Recordatorio de Pago</option>
                    <option value="Nuevo curso">Promoción de Nuevo Curso</option>
                </select>
            </div>

            <div class="form-group">
                <label>Seleccionar Destinatario(s)</label>
                <div class="search-input-wrap" style="max-width: 100%;">
                    <span class="search-icon">👥</span>
                    <input type="text" id="waSearchDest" placeholder="Buscar estudiante...">
                </div>
                <div id="waDestResults" style="margin-top:5px; max-height:120px; overflow-y:auto; display:none; background:#fff; border:1px solid var(--border-color); border-radius:var(--radius-md)"></div>
                <div id="waSelectedDest" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:5px"></div>
            </div>

            <div class="form-group">
                <label>Mensaje</label>
                <textarea id="waMessage" class="form-control" rows="5" placeholder="Escribe el mensaje aquí o selecciona una plantilla..."></textarea>
                <p style="font-size:0.75rem; color:var(--text-secondary); margin-top:5px">Puedes usar variables como [nombre], [curso], [monto], [fecha].</p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                <div class="toggle-group" style="border:none; padding:0">
                    <span class="toggle-label" style="font-size:0.8rem">Adjuntar PDF de matrícula</span>
                    <label class="toggle-switch" style="margin-left:10px">
                        <input type="checkbox" id="waAttachPDF">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button class="btn btn-wa" id="btnSendWA" style="padding:12px 30px">
                    🚀 Enviar WhatsApp
                </button>
            </div>

            <!-- Historial Reciente -->
            <div style="margin-top:30px">
                <h4 style="font-size:0.9rem; margin-bottom:12px; font-weight:700">Historial de Envíos</h4>
                <div style="overflow-x: auto;">
                    <table class="data-table" style="font-size:0.8rem">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="waHistoryBody">
                            <!-- Cargado dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Plantillas y Preview -->
        <div>
            <div class="card" style="margin-bottom: 20px;">
                <h3 class="card-title">📋 Plantillas</h3>
                <div id="waTemplates">
                    <!-- Cargado dinámicamente -->
                    <div class="spinner"></div>
                </div>
            </div>

            <div class="wa-chat-container animate-in">
                <div class="wa-chat-header">
                    <div class="wa-chat-avatar">SE</div>
                    <div>
                        <div class="wa-chat-name" id="previewName">Vista Previa</div>
                        <div class="wa-chat-status">en línea</div>
                    </div>
                </div>
                <div class="wa-chat-body" id="waChatBody">
                    <div class="wa-bubble wa-bubble-out">
                        <span id="previewText">Selecciona un destinatario y escribe un mensaje para ver la vista previa aquí...</span>
                        <div class="wa-bubble-time"><?= date('H:i') ?></div>
                    </div>
                </div>
                <div class="wa-chat-input">
                    <input type="text" placeholder="Escribe un mensaje" disabled>
                    <div class="wa-send-btn">➤</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
