/**
 * Cursos - JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {
    loadCursos();
    loadDocentesSelect();

    document.getElementById('btnSearch').addEventListener('click', loadCursos);
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loadCursos();
    });
    document.getElementById('btnSaveCurso').addEventListener('click', saveCurso);
});

async function loadCursos() {
    const search = document.getElementById('searchInput').value;
    const tbody = document.getElementById('cursosTableBody');

    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:40px"><div class="spinner"></div></td></tr>';

    const response = await apiRequest(`cursos.php?search=${encodeURIComponent(search)}`);
    
    if (!response || !response.data) return;

    tbody.innerHTML = response.data.map(c => `
        <tr class="animate-in" style="border-left: 4px solid ${c.color}">
            <td style="font-weight:700">${c.nombre}</td>
            <td>${c.horario || '-'}</td>
            <td><span class="badge badge-info">${c.docente_nombre || 'Sin asignar'}</span></td>
            <td style="font-weight:700">${formatMoney(c.precio)}</td>
            <td>${c.inscritos}/${c.cupos_total}</td>
            <td>${getBadgeHTML(c.estado)}</td>
            <td style="text-align: right;">
                <div style="display:flex;gap:5px;justify-content:flex-end">
                    <button class="btn-icon" title="Editar" onclick="editCurso(${JSON.stringify(c).replace(/"/g, '&quot;')})">✏️</button>
                    <button class="btn-icon" title="Eliminar" onclick="deleteCurso(${c.id})">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

async function loadDocentesSelect() {
    const response = await apiRequest('docentes.php');
    if (response && response.data) {
        const select = document.getElementById('curDocente');
        select.innerHTML = '<option value="">-- Sin asignar --</option>' + 
            response.data.map(d => `<option value="${d.id}">${d.apellidos}, ${d.nombres}</option>`).join('');
    }
}

function openCursoModal() {
    document.getElementById('modalTitle').textContent = 'Nuevo Curso';
    document.getElementById('cursoForm').reset();
    document.getElementById('cursoId').value = '';
    openModal('modalCurso');
}

function editCurso(c) {
    document.getElementById('modalTitle').textContent = 'Editar Curso';
    document.getElementById('cursoId').value = c.id;
    document.getElementById('curNombre').value = c.nombre;
    document.getElementById('curHorario').value = c.horario || '';
    document.getElementById('curDocente').value = c.docente_id || '';
    document.getElementById('curModalidad').value = c.modalidad;
    document.getElementById('curDuracion').value = c.duracion || '';
    document.getElementById('curCupos').value = c.cupos_total;
    document.getElementById('curPrecio').value = c.precio;
    document.getElementById('curColor').value = c.color || '#2563eb';
    document.getElementById('curEstado').value = c.estado;
    openModal('modalCurso');
}

async function saveCurso() {
    const form = document.getElementById('cursoForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    const id = data.id;

    if (!data.nombre || !data.precio) {
        return showToast('Nombre y Precio son obligatorios', 'error');
    }

    const method = id ? 'PUT' : 'POST';
    const response = await apiRequest('cursos.php', method, data);

    if (response && (response.success || response.id)) {
        showToast(id ? 'Curso actualizado' : 'Curso registrado');
        closeModal('modalCurso');
        loadCursos();
    } else {
        showToast(response.error || 'Error al guardar', 'error');
    }
}

async function deleteCurso(id) {
    if (!confirm('¿Estás seguro de eliminar este curso? No podrá eliminarse si tiene matrículas asociadas.')) return;

    const response = await apiRequest(`cursos.php?id=${id}`, 'DELETE');
    if (response && response.success) {
        showToast('Curso eliminado');
        loadCursos();
    } else {
        showToast(response.error || 'Error al eliminar', 'error');
    }
}
