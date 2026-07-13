<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'asistente-ia.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Asistente IA – Recomendaciones</h2>
        <div class="header-right">
            <span class="header-badge alerts"><span class="dot"></span> IA Operativa</span>
        </div>
    </div>

    <div class="content-grid" style="grid-template-columns: 450px 1fr;">
        <!-- Panel de Análisis -->
        <div>
            <div class="card" style="margin-bottom:20px">
                <h3 class="card-title">🔍 Analizar Estudiante</h3>
                <div class="search-bar" style="margin-bottom:15px">
                    <div class="search-input-wrap" style="max-width:100%">
                        <span class="search-icon">👤</span>
                        <input type="text" id="iaSearchStudent" placeholder="Buscar por DNI o nombre...">
                    </div>
                </div>
                <div id="iaSearchStore" style="display:none; max-height:200px; overflow-y:auto; border:1px solid var(--border-color); border-radius:var(--radius-md); margin-bottom:15px"></div>
                
                <div id="selectedStudentIA" class="info-banner info" style="display:none; margin-bottom:15px">
                    <span>👤 Analizando a: <strong id="iaStudentName">--</strong></span>
                </div>

                <button class="btn btn-primary" id="btnAnalizar" style="width:100%; padding:12px" disabled>
                    🤖 Iniciar Análisis IA
                </button>
            </div>

            <!-- Alertas de Deserción -->
            <div class="card">
                <div class="card-title">⚠️ Riesgo de Deserción</div>
                <div id="iaDesertionList">
                    <!-- Cargado dinámicamente -->
                    <div class="spinner"></div>
                </div>
            </div>
        </div>

        <!-- Resultados IA -->
        <div id="iaResults" style="display:none">
            <div class="card animate-in" style="margin-bottom:20px">
                <h3 class="card-title">📈 Perfil y Métricas</h3>
                <div class="content-grid-3">
                    <div class="metric-card">
                        <div class="metric-circle success" id="mRetencion">--%</div>
                        <div class="metric-info"><h4>Retención</h4><p>Probabilidad</p></div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-circle info" id="mPerfil">--</div>
                        <div class="metric-info"><h4>Perfil TI</h4><p>Nivel técnico</p></div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-circle warning" id="mOportunidad">--</div>
                        <div class="metric-info"><h4>Oportunidad</h4><p>Cross-selling</p></div>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <!-- Cursos Recomendados -->
                <div class="card animate-in">
                    <div class="card-title">🎯 Cursos Recomendados</div>
                    <div id="iaRecomendaciones">
                        <!-- Cargado dinámicamente -->
                    </div>
                    <div class="info-banner ia" style="margin-top:15px; font-size:0.75rem">
                        <span>Basado en el historial de cursos y perfil de egresado.</span>
                    </div>
                </div>

                <!-- Chat IA -->
                <div class="ia-chat-container animate-in">
                    <div class="card-title" style="padding:15px 15px 0">💬 Consultar a la IA</div>
                    <div class="ia-chat-body" id="iaChatBody">
                        <div class="ia-bubble ia-bubble-bot">
                            Hola, soy el asistente de SEPAE. ¿Qué deseas saber sobre este estudiante?
                        </div>
                    </div>
                    <div class="ia-chat-input">
                        <input type="text" id="iaChatInput" placeholder="Preguntar algo...">
                        <button id="btnSendIAChat">Enviar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Placeholder Inicial -->
        <div id="iaPlaceholder" style="display:flex; align-items:center; justify-content:center; background:#fff; border-radius:var(--radius-lg); border:1px dashed var(--border-color); color:var(--text-muted); flex-direction:column; padding:40px">
            <div style="font-size:4rem; margin-bottom:20px">🤖</div>
            <h3>Asistente de Inteligencia Artificial</h3>
            <p style="margin-top:10px">Selecciona un estudiante para generar recomendaciones personalizadas.</p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
