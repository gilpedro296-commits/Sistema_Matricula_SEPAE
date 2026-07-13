<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'estudiantes.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Gestión de Estudiantes</h2>
        <div class="header-right">
            <button class="btn btn-primary" onclick="openNewStudentModal()">
                <span class="nav-icon">➕</span> Nuevo estudiante
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar">
            <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Buscar por DNI o nombre...">
            </div>
            
            <select id="filterEstado" class="filter-select">
                <option value="">Todos los estados</option>
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
                <option value="Riesgo">Riesgo</option>
            </select>

            <button id="btnSearch" class="btn btn-outline">Filtrar</button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="card-title">
            <span class="icon">👥</span> Directorio de Estudiantes
            <span style="margin-left: auto; font-size: 0.8rem; font-weight: normal; color: var(--text-secondary);" id="totalRecords">-- registros</span>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombres y Apellidos</th>
                        <th>WhatsApp</th>
                        <th>Cursos</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="estudiantesTableBody">
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px"><div class="spinner"></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Estudiante -->
<div class="modal-overlay" id="modalStudent">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalTitle">Nuevo Estudiante</h3>
            <button class="modal-close" onclick="closeModal('modalStudent')">×</button>
        </div>
        <form id="studentForm">
            <input type="hidden" name="id" id="studentId">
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
            <div class="form-group">
                <label>Estado</label>
                <select name="estado" class="form-control">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                    <option value="Riesgo">Riesgo</option>
                </select>
            </div>
        </form>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modalStudent')">Cancelar</button>
            <button class="btn btn-primary" id="btnSaveStudent">Guardar Cambios</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
