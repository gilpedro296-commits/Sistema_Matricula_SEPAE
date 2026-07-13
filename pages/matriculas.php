<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'matriculas.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Lista de Matrículas</h2>
        <div class="header-right">
            <a href="nueva-matricula.php" class="btn btn-primary">
                <span class="nav-icon">➕</span> Nueva matrícula
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar">
            <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Buscar por código, estudiante o curso...">
            </div>
            
            <select id="filterEstado" class="filter-select">
                <option value="">Todos los estados</option>
                <option value="Confirmada">Confirmada</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Nueva">Nueva</option>
                <option value="Cancelada">Cancelada</option>
            </select>

            <button id="btnSearch" class="btn btn-outline">Filtrar</button>
        </div>
    </div>

    <!-- Tabla de Matrículas -->
    <div class="card">
        <div class="card-title">
            <span class="icon">📋</span> Registros de Matrículas
            <span style="margin-left: auto; font-size: 0.8rem; font-weight: normal; color: var(--text-secondary);" id="totalRecords">-- registros</span>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estudiante</th>
                        <th>Programa / Curso</th>
                        <th>Fecha</th>
                        <th>Pago</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="matriculasTableBody">
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px">
                            <div class="spinner"></div>
                            <p style="margin-top:10px;color:var(--text-secondary)">Cargando matrículas...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-icon">📂</div>
            <p>No se encontraron matrículas con los criterios de búsqueda.</p>
        </div>
    </div>
</main>

<!-- Modal de Detalles -->
<div class="modal-overlay" id="modalDetails">
    <div class="modal">
        <div class="modal-header">
            <h3>Detalles de Matrícula</h3>
            <button class="modal-close" onclick="closeModal('modalDetails')">×</button>
        </div>
        <div id="modalContent">
            <!-- Cargado dinámicamente -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modalDetails')">Cerrar</button>
            <button id="btnEditStatus" class="btn btn-primary">Cambiar Estado</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
