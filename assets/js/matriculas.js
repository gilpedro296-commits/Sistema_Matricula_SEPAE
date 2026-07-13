/**
 * Matrículas - JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {
    loadMatriculas();

    // Eventos
    document.getElementById('btnSearch').addEventListener('click', loadMatriculas);
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loadMatriculas();
    });
    document.getElementById('filterEstado').addEventListener('change', loadMatriculas);
});

async function loadMatriculas() {
    const search = document.getElementById('searchInput').value;
    const estado = document.getElementById('filterEstado').value;
    
    const tbody = document.getElementById('matriculasTableBody');
    const emptyState = document.getElementById('emptyState');
    
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:40px"><div class="spinner"></div></td></tr>';
    emptyState.style.display = 'none';

    const response = await apiRequest(`matriculas.php?search=${encodeURIComponent(search)}&estado=${encodeURIComponent(estado)}`);
    
    if (!response || !response.data) {
        tbody.innerHTML = '';
        emptyState.style.display = 'block';
        return;
    }

    const matriculas = response.data;
    document.getElementById('totalRecords').textContent = `${response.total} registros`;

    if (matriculas.length === 0) {
        tbody.innerHTML = '';
        emptyState.style.display = 'block';
        return;
    }

    tbody.innerHTML = matriculas.map(m => `
        <tr class="animate-in">
            <td style="font-weight:700;color:var(--sidebar-active)">${m.codigo}</td>
            <td>
                <div style="font-weight:600">${m.estudiante_nombre}</div>
                <div style="font-size:0.75rem;color:var(--text-secondary)">DNI: ${m.dni}</div>
            </td>
            <td>
                <div style="font-weight:500">${m.curso_nombre}</div>
                <div style="font-size:0.75rem;color:var(--text-secondary)">${m.modalidad_pago || 'Pago total'}</div>
            </td>
            <td>${formatDate(m.fecha)}</td>
            <td>${getBadgeHTML(m.pago_estado, 'pago')}</td>
            <td>${getBadgeHTML(m.estado)}</td>
            <td style="text-align: right;">
                <div style="display:flex;gap:5px;justify-content:flex-end">
                    <button class="btn-icon" title="Ver detalles" onclick="viewDetails(${m.id})">👁️</button>
                    <a href="ficha-pdf.php?id=${m.id}" class="btn-icon" title="Ver Ficha PDF">📄</a>
                    <button class="btn-icon" title="WhatsApp" onclick="sendWA('${m.whatsapp}', '${m.estudiante_nombre}')">💬</button>
                </div>
            </td>
        </tr>
    `).join('');
}

async function viewDetails(id) {
    const m = await apiRequest(`matriculas.php?id=${id}`);
    if (!m) return;

    const content = document.getElementById('modalContent');
    content.innerHTML = `
        <div class="summary-list">
            <li><span class="label">Código:</span> <span class="value">${m.codigo}</span></li>
            <li><span class="label">Estudiante:</span> <span class="value">${m.nombres} ${m.apellidos}</span></li>
            <li><span class="label">Curso:</span> <span class="value">${m.curso_nombre}</span></li>
            <li><span class="label">Fecha:</span> <span class="value">${formatDate(m.fecha)}</span></li>
            <li><span class="label">Estado Actual:</span> <span class="value">${getBadgeHTML(m.estado)}</span></li>
            <li><span class="label">Modalidad Pago:</span> <span class="value">${m.modalidad_pago}</span></li>
            <li><span class="label">Método Pago:</span> <span class="value">${m.metodo_pago}</span></li>
        </div>
        <div style="margin-top:15px">
            <label style="font-size:0.8rem;font-weight:600;color:var(--text-secondary)">Observaciones:</label>
            <p style="font-size:0.85rem;margin-top:5px;padding:10px;background:#f8fafc;border-radius:var(--radius-sm)">
                ${m.observaciones || 'Sin observaciones'}
            </p>
        </div>
    `;

    openModal('modalDetails');

    document.getElementById('btnEditStatus').onclick = () => updateStatus(m.id, m.estado);
}

async function updateStatus(id, currentStatus) {
    const newStatus = prompt('Ingrese el nuevo estado (Confirmada, Pendiente, Nueva, Cancelada):', currentStatus);
    if (!newStatus || newStatus === currentStatus) return;

    const result = await apiRequest('matriculas.php', 'PUT', { id, estado: newStatus });
    if (result && result.success) {
        showToast('Estado actualizado correctamente', 'success');
        closeModal('modalDetails');
        loadMatriculas();
    }
}

function sendWA(phone, name) {
    showToast(`Abriendo chat de WhatsApp para ${name}...`, 'info');
    // En un sistema real, esto abriría wa.me
    window.open(`https://wa.me/${phone.replace(/\s+/g, '')}`, '_blank');
}
