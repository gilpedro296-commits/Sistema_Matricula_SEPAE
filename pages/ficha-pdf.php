<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'ficha-pdf.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

$id = $_GET['id'] ?? null;
?>

<main class="main-content">
    <div class="page-header">
        <h2>Ficha de Matrícula PDF</h2>
        <div class="header-right">
            <button class="btn btn-wa" id="btnSendWA">
                <span>💬</span> Enviar por WhatsApp
            </button>
            <button class="btn btn-danger" id="btnDownloadPDF">
                <span>📄</span> Descargar PDF
            </button>
        </div>
    </div>

    <div class="content-grid" style="grid-template-columns: 350px 1fr;">
        <!-- Selector/Config -->
        <div class="card">
            <h3 class="card-title">Configuración</h3>
            
            <div class="form-group">
                <label>Seleccionar Matrícula</label>
                <select id="selectMatricula" class="form-control">
                    <option value="">Cargando...</option>
                </select>
            </div>

            <div class="config-section" style="margin-top:20px;">
                <h3>Opciones de Ficha</h3>
                <div class="toggle-group">
                    <span class="toggle-label">Incluir Código QR</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked id="cfgQR">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="toggle-group">
                    <span class="toggle-label">Firma Digitalizada</span>
                    <label class="toggle-switch">
                        <input type="checkbox" id="cfgFirma">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="toggle-group" style="border:none">
                    <span class="toggle-label">Color de Marca</span>
                    <div class="color-options" style="margin-top:10px">
                        <div class="color-dot active" style="background:#1a3a5c"></div>
                        <div class="color-dot" style="background:#2563eb"></div>
                        <div class="color-dot" style="background:#059669"></div>
                        <div class="color-dot" style="background:#dc2626"></div>
                    </div>
                </div>
            </div>

            <div class="info-banner success" style="margin-top:20px;">
                <span>✅ Matrícula confirmada. El PDF está listo para ser generado.</span>
            </div>
        </div>

        <!-- Vista Previa PDF -->
        <div class="pdf-container" id="pdfPreviewArea">
            <div id="pdfPreview" class="pdf-preview animate-in" style="font-family: 'Segoe UI', Arial, sans-serif; max-width: 650px; margin: 0 auto; background: white; padding: 40px; color: #1a1a2e;">
                
                <!-- Encabezado con franja de color -->
                <div style="display:flex; align-items:center; gap:20px; padding-bottom:15px; border-bottom:3px solid #1a3a5c; margin-bottom:20px;">
                    <div style="width:60px; height:60px; background:linear-gradient(135deg, #1a3a5c, #2563eb); border-radius:12px; display:flex; align-items:center; justify-content:center; color:white; font-weight:900; font-size:1.3rem; flex-shrink:0;">S</div>
                    <div style="flex:1;">
                        <h2 style="margin:0; font-size:1.2rem; color:#1a3a5c; letter-spacing:0.5px;">SEPAE – Centro de Certificación en TI</h2>
                        <p style="margin:3px 0 0; font-size:0.75rem; color:#64748b;">Av. España 1520, Trujillo | RUC: 20123456789 | www.sepae.edu.pe</p>
                    </div>
                    <div style="text-align:right; flex-shrink:0;">
                        <div style="font-weight:800; color:#1a3a5c; font-size:1.1rem; background:#e8f0fe; padding:6px 14px; border-radius:8px;" id="pdfCodigo">MAT-000</div>
                        <div style="font-size:0.7rem; color:#64748b; margin-top:4px;" id="pdfFecha">Fecha: --/--/----</div>
                    </div>
                </div>

                <!-- Título del documento -->
                <div style="text-align:center; margin-bottom:25px;">
                    <h3 style="margin:0; font-size:1rem; color:#1a3a5c; letter-spacing:2px; text-transform:uppercase; border-bottom:1px dashed #cbd5e1; padding-bottom:10px;">Ficha de Matrícula y Compromiso Académico</h3>
                </div>

                <!-- DATOS DEL ESTUDIANTE -->
                <div style="margin-bottom:20px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                        <span style="background:#1a3a5c; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">DATOS DEL ESTUDIANTE</span>
                        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
                    </div>
                    <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:35%;">Nombres y Apellidos</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700; color:#1a1a2e;" id="pdfEstudiante">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">DNI / Documento</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfDni">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Correo Electrónico</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfCorreo">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">WhatsApp</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfWhatsApp">--</td>
                        </tr>
                    </table>
                </div>

                <!-- DETALLES DEL PROGRAMA -->
                <div style="margin-bottom:20px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                        <span style="background:#2563eb; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">DETALLES DEL PROGRAMA</span>
                        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
                    </div>
                    <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:35%;">Programa / Curso</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0; font-weight:700; color:#2563eb;" id="pdfCurso">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Horario</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfHorario">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Modalidad</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfModalidad">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Duración</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfDuracion">--</td>
                        </tr>
                    </table>
                </div>

                <!-- INFORMACIÓN DE PAGO -->
                <div style="margin-bottom:25px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                        <span style="background:#059669; color:white; padding:3px 10px; border-radius:4px; font-size:0.7rem; font-weight:700; letter-spacing:1px;">INFORMACIÓN DE PAGO</span>
                        <div style="flex:1; height:1px; background:#e2e8f0;"></div>
                    </div>
                    <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569; width:35%;">Modalidad de Pago</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfModPago">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f8fafc; border:1px solid #e2e8f0; font-weight:600; color:#475569;">Método de Pago</td>
                            <td style="padding:8px 12px; border:1px solid #e2e8f0;" id="pdfMetodo">--</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; font-weight:700; color:#166534;">COSTO TOTAL</td>
                            <td style="padding:8px 12px; border:1px solid #bbf7d0; background:#f0fdf4; font-weight:800; color:#166534; font-size:1.05rem;" id="pdfPrecio">--</td>
                        </tr>
                    </table>
                </div>

                <!-- FIRMAS Y QR -->
                <div style="display:flex; gap:20px; align-items:flex-end; margin-top:30px; padding-top:10px;">
                    <div style="flex:1; text-align:center;">
                        <div style="height:50px;"></div>
                        <div style="border-top:1.5px solid #1a1a2e; padding-top:6px; font-size:0.72rem; color:#475569; font-weight:600;">Firma del Estudiante</div>
                    </div>
                    <div style="flex-shrink:0; text-align:center;">
                        <div id="qrCodeContainer" style="width:90px; height:90px; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; border-radius:6px; overflow:hidden;">
                            <span style="font-size:0.6rem; color:#94a3b8;">[QR]</span>
                        </div>
                        <div style="font-size:0.6rem; color:#94a3b8; margin-top:3px;">Verificación</div>
                    </div>
                    <div style="flex:1; text-align:center;">
                        <div style="height:50px;"></div>
                        <div style="border-top:1.5px solid #1a1a2e; padding-top:6px; font-size:0.72rem; color:#475569; font-weight:600;">Administración SEPAE</div>
                    </div>
                </div>

                <!-- Sello de procesamiento -->
                <div style="margin-top:25px; text-align:center; padding:10px; border:2px dashed #059669; border-radius:8px; background:#f0fdf4;">
                    <span style="color:#059669; font-weight:700; font-size:0.8rem; letter-spacing:1px;">✅ MATRÍCULA PROCESADA EXITOSAMENTE</span>
                </div>

                <!-- Pie de página -->
                <div style="margin-top:15px; text-align:center; font-size:0.65rem; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:10px;">
                    <p style="margin:0;">Documento generado electrónicamente por el Sistema de Matrículas SEPAE | Este documento es válido sin firma y sello cuando se verifica mediante el código QR.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const INITIAL_ID = <?= json_encode($id) ?>;
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
