/**
 * Docentes - JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {
    loadDocentes();

    document.getElementById('btnSearch').addEventListener('click', loadDocentes);
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loadDocentes();
    });
    document.getElementById('btnSaveDocente').addEventListener('click', saveDocente);
});

async function loadDocentes() {
    const search = document.getElementById('searchInput').value;
    const tbody = document.getElementById('docentesTableBody');

    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px"><div class="spinner"></div></td></tr>';

    const response = await apiRequest(`docentes.php?search=${encodeURIComponent(search)}`);
    
    if (!response || !response.data) return;

    if (response.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-secondary)">No se encontraron docentes.</td></tr>';
        return;
    }

    tbody.innerHTML = response.data.map(d => `
        <tr class="animate-in">
            <td style="font-weight:700">${d.apellidos}, ${d.nombres}</td>
            <td>${d.especialidad || '-'}</td>
            <td>${d.whatsapp || '-'}</td>
            <td>${d.correo || '-'}</td>
            <td>${getBadgeHTML(d.estado)}</td>
            <td style="text-align: right;">
                <div style="display:flex;gap:5px;justify-content:flex-end">
                    <button class="btn-icon" title="Editar" onclick="editDocente(${JSON.stringify(d).replace(/"/g, '&quot;')})">✏️</button>
                    <button class="btn-icon" title="Eliminar" onclick="deleteDocente(${d.id})">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openDocenteModal() {
    document.getElementById('modalTitle').textContent = 'Nuevo Docente';
    document.getElementById('docenteForm').reset();
    document.getElementById('docenteId').value = '';
    openModal('modalDocente');
}

function editDocente(d) {
    document.getElementById('modalTitle').textContent = 'Editar Docente';
    document.getElementById('docenteId').value = d.id;
    document.getElementById('docNombres').value = d.nombres;
    document.getElementById('docApellidos').value = d.apellidos;
    document.getElementById('docEspecialidad').value = d.especialidad || '';
    document.getElementById('docWhatsapp').value = d.whatsapp || '';
    document.getElementById('docCorreo').value = d.correo || '';
    document.getElementById('docEstado').value = d.estado;
    openModal('modalDocente');
}

async function saveDocente() {
    const form = document.getElementById('docenteForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    const id = data.id;

    if (!data.nombres || !data.apellidos) {
        return showToast('Nombres y Apellidos son obligatorios', 'error');
    }

    const method = id ? 'PUT' : 'POST';
    const response = await apiRequest('docentes.php', method, data);

    if (response && (response.success || response.id)) {
        showToast(id ? 'Docente actualizado' : 'Docente registrado');
        closeModal('modalDocente');
        loadDocentes();
    } else {
        showToast(response.error || 'Error al guardar', 'error');
    }
}

async function deleteDocente(id) {
    if (!confirm('¿Estás seguro de eliminar este docente?')) return;

    const response = await apiRequest(`docentes.php?id=${id}`, 'DELETE');
    if (response && response.success) {
        showToast('Docente eliminado');
        loadDocentes();
    } else {
        showToast(response.error || 'Error al eliminar', 'error');
    }
}
