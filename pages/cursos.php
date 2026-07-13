<?php
require_once __DIR__ . '/../config/database.php';
$pageScript = 'cursos.js';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Gestión de Cursos</h2>
        <div class="header-right">
            <button class="btn btn-primary" onclick="openCursoModal()">
                <span>➕</span> Nuevo Curso
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="search-bar">
            <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Buscar curso...">
            </div>
            <button id="btnSearch" class="btn btn-outline">Filtrar</button>
        </div>
    </div>

    <!-- Tabla de Cursos -->
    <div class="card">
        <div class="card-title">
            <span class="icon">📚</span> Listado de Cursos
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Horario</th>
                        <th>Docente</th>
                        <th>Precio</th>
                        <th>Cupos</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="cursosTableBody">
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px"><div class="spinner"></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Curso -->
<div class="modal-overlay" id="modalCurso">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3 id="modalTitle">Nuevo Curso</h3>
            <button class="modal-close" onclick="closeModal('modalCurso')">×</button>
        </div>
        <form id="cursoForm">
            <input type="hidden" name="id" id="cursoId">
            <div class="form-group">
                <label>Nombre del Curso</label>
                <input type="text" name="nombre" id="curNombre" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Horario</label>
                    <input type="text" name="horario" id="curHorario" class="form-control" placeholder="Ej: Lun-Mié 7pm">
                </div>
                <div class="form-group">
                    <label>Docente Responsable</label>
                    <select name="docente_id" id="curDocente" class="form-control">
                        <option value="">-- Sin asignar --</option>
                        <!-- Cargado dinámicamente -->
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Modalidad</label>
                    <select name="modalidad" id="curModalidad" class="form-control">
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Híbrido">Híbrido</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Duración</label>
                    <input type="text" name="duracion" id="curDuracion" class="form-control" placeholder="Ej: 8 semanas">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Cupos Totales</label>
                    <input type="number" name="cupos_total" id="curCupos" class="form-control" value="20">
                </div>
                <div class="form-group">
                    <label>Precio (S/.)</label>
                    <input type="number" step="0.01" name="precio" id="curPrecio" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Color en UI</label>
                    <input type="color" name="color" id="curColor" class="form-control" value="#2563eb" style="height:40px; padding:2px">
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" id="curEstado" class="form-control">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
        </form>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('modalCurso')">Cancelar</button>
            <button class="btn btn-primary" id="btnSaveCurso">Guardar Curso</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
