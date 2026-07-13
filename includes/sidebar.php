<?php
// Determinar la página activa
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/IMAGENES/logo_Sepae.jpg" alt="SEPAE Logo" style="max-width: 100%; height: auto; margin-bottom: 10px; display: block;">
        <p>Sistema de Matrículas</p>
    </div>

    <div class="sidebar-nav">
        <a href="<?= BASE_URL ?>/pages/dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        <a href="<?= BASE_URL ?>/pages/matriculas.php" class="<?= $currentPage === 'matriculas' ? 'active' : '' ?>">
            <span class="nav-icon">📋</span>
            Matrículas
        </a>
        <a href="<?= BASE_URL ?>/pages/cursos.php" class="<?= $currentPage === 'cursos' ? 'active' : '' ?>">
            <span class="nav-icon">📚</span>
            Cursos
        </a>
        <a href="<?= BASE_URL ?>/pages/docentes.php" class="<?= $currentPage === 'docentes' ? 'active' : '' ?>">
            <span class="nav-icon">👨‍🏫</span>
            Docentes
        </a>
        <a href="<?= BASE_URL ?>/pages/nueva-matricula.php" class="<?= $currentPage === 'nueva-matricula' ? 'active' : '' ?>">
            <span class="nav-icon">➕</span>
            Nueva matrícula
        </a>
        <a href="<?= BASE_URL ?>/pages/ficha-pdf.php" class="<?= $currentPage === 'ficha-pdf' ? 'active' : '' ?>">
            <span class="nav-icon">📄</span>
            Ficha PDF
            <span class="nav-badge badge-pdf">PDF</span>
        </a>
        <a href="<?= BASE_URL ?>/pages/whatsapp.php" class="<?= $currentPage === 'whatsapp' ? 'active' : '' ?>">
            <span class="nav-icon">💬</span>
            WhatsApp
            <span class="nav-badge badge-wa">WA</span>
        </a>
        <a href="<?= BASE_URL ?>/pages/asistente-ia.php" class="<?= $currentPage === 'asistente-ia' ? 'active' : '' ?>">
            <span class="nav-icon">🤖</span>
            Asistente IA
            <span class="nav-badge badge-ia">IA</span>
        </a>
        <a href="<?= BASE_URL ?>/pages/estudiantes.php" class="<?= $currentPage === 'estudiantes' ? 'active' : '' ?>">
            <span class="nav-icon">👥</span>
            Estudiantes
        </a>
        <a href="<?= BASE_URL ?>/pages/pagos.php" class="<?= $currentPage === 'pagos' ? 'active' : '' ?>">
            <span class="nav-icon">💰</span>
            Pagos
        </a>
        <a href="<?= BASE_URL ?>/pages/reportes.php" class="<?= $currentPage === 'reportes' ? 'active' : '' ?>">
            <span class="nav-icon">📈</span>
            Reportes
        </a>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-user-avatar"><?= substr($_SESSION['user_name'], 0, 1) . substr(explode(' ', $_SESSION['user_name'])[1] ?? '', 0, 1) ?></div>
        <div class="sidebar-user-info">
            <h4><?= $_SESSION['user_name'] ?></h4>
            <p><?= $_SESSION['user_role'] ?></p>
        </div>
        <button onclick="logout()" class="btn-icon" title="Cerrar sesión" style="margin-left:auto; background:transparent; border:none; color:var(--sidebar-text)">
            🚪
        </button>
    </div>
</nav>

<script>
async function logout() {
    if (confirm('¿Deseas cerrar la sesión?')) {
        const response = await apiRequest('auth.php?action=logout');
        if (response && response.success) {
            window.location.href = '<?= BASE_URL ?>/login.php';
        }
    }
}
</script>
