<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'docentes.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Gestión de Docentes</h2>
        <div class="header-right">
            <button class="btn btn-primary" onclick="openDocenteModal()">
                <span>➕</span> Nuevo Docente
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar">
            <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Buscar por nombre, apellidos o especialidad...">
            </div>
            <button id="btnSearch" class="btn btn-outline">Filtrar</button>
        </div>
    </div>

    <!-- Tabla de Docentes -->
    <div class="card">
        <div class="card-title">
            <span class="icon">👨‍🏫</span> Listado de Docentes
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Especialidad</th>
                        <th>WhatsApp</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="docentesTableBody">
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px"><div class="spinner"></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Docente -->
<div class="modal-overlay" id="modalDocente">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalTitle">Nuevo Docente</h3>
            <button class="modal-close" onclick="closeModal('modalDocente')">×</button>
        </div>
        <form id="docenteForm">
            <input type="hidden" name="id" id="docenteId">
            <div class="form-row">
                <div class="form-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" id="docNombres" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" id="docApellidos" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Especialidad</label>
                <input type="text" name="especialidad" id="docEspecialidad" class="form-control" placeholder="Ej: Redes, Ciberseguridad...">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>WhatsApp</label>
                    <input type="text" name="whatsapp" id="docWhatsapp" class="form-control" placeholder="+51 999 999 999">
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" id="docEstado" class="form-control">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="correo" id="docCorreo" class="form-control">
            </div>
        </form>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modalDocente')">Cancelar</button>
            <button class="btn btn-primary" id="btnSaveDocente">Guardar Docente</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
