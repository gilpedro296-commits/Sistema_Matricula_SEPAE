/**
 * Estudiantes - JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {
    loadEstudiantes();

    document.getElementById('btnSearch').addEventListener('click', loadEstudiantes);
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loadEstudiantes();
    });
    document.getElementById('filterEstado').addEventListener('change', loadEstudiantes);
    document.getElementById('btnSaveStudent').addEventListener('click', saveStudent);
});

async function loadEstudiantes() {
    const search = document.getElementById('searchInput').value;
    const estado = document.getElementById('filterEstado').value;
    const tbody = document.getElementById('estudiantesTableBody');

    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px"><div class="spinner"></div></td></tr>';

    const response = await apiRequest(`estudiantes.php?search=${encodeURIComponent(search)}&estado=${encodeURIComponent(estado)}`);
    
    if (!response || !response.data) return;

    document.getElementById('totalRecords').textContent = `${response.total} registros`;

    tbody.innerHTML = response.data.map(e => `
        <tr class="animate-in">
            <td>${e.dni}</td>
            <td style="font-weight:600">${e.nombres} ${e.apellidos}</td>
            <td>
                <div style="display:flex;align-items:center;gap:5px">
                    <span style="color:var(--wa-green)">●</span> ${e.whatsapp}
                </div>
            </td>
            <td>${getBadgeHTML(e.total_cursos.toString(), 'wa')}</td>
            <td>${getBadgeHTML(e.estado)}</td>
            <td style="text-align: right;">
                <div style="display:flex;gap:5px;justify-content:flex-end">
                    <button class="btn-icon" title="Editar" onclick="editStudent(${JSON.stringify(e).replace(/"/g, '&quot;')})">✏️</button>
                    <button class="btn-icon" title="WhatsApp" onclick="window.open('https://wa.me/${e.whatsapp.replace(/\s+/g, '')}', '_blank')">💬</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openNewStudentModal() {
    document.getElementById('modalTitle').textContent = 'Nuevo Estudiante';
    document.getElementById('studentForm').reset();
    document.getElementById('studentId').value = '';
    openModal('modalStudent');
}

function editStudent(s) {
    document.getElementById('modalTitle').textContent = 'Editar Estudiante';
    const form = document.getElementById('studentForm');
    form.id.value = s.id;
    form.dni.value = s.dni;
    form.nombres.value = s.nombres;
    form.apellidos.value = s.apellidos;
    form.correo.value = s.correo;
    form.whatsapp.value = s.whatsapp;
    form.estado.value = s.estado;
    openModal('modalStudent');
}

async function saveStudent() {
    const form = document.getElementById('studentForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    const id = data.id;

    if (!data.dni || !data.nombres || !data.apellidos || !data.whatsapp) {
        return showToast('DNI, Nombres, Apellidos y WhatsApp son obligatorios', 'error');
    }

    if (!validateDNI(data.dni)) {
        return showToast('El DNI debe tener exactamente 8 dígitos', 'warning');
    }

    if (!validateWhatsApp(data.whatsapp)) {
        return showToast('WhatsApp inválido. Use formato +51999999999 (9 dígitos tras el código)', 'warning');
    }

    const method = id ? 'PUT' : 'POST';
    const response = await apiRequest('estudiantes.php', method, data);

    if (response && response.success) {
        showToast(id ? 'Estudiante actualizado' : 'Estudiante registrado');
        closeModal('modalStudent');
        loadEstudiantes();
    } else {
        showToast(response.error || 'Error al guardar', 'error');
    }
}
