/**
 * WhatsApp - JavaScript
 */
let selectedDests = [];

document.addEventListener('DOMContentLoaded', () => {
    loadData();

    document.getElementById('waSearchDest').addEventListener('input', debounce(searchDest, 300));
    document.getElementById('waMessage').addEventListener('input', updatePreview);
    document.getElementById('btnSendWA').addEventListener('click', sendWA);
});

async function loadData() {
    const response = await apiRequest('reportes.php?action=notificaciones');
    if (!response) return;

    // Plantillas
    const templatesDiv = document.getElementById('waTemplates');
    templatesDiv.innerHTML = response.plantillas.map(t => `
        <div class="template-card" onclick="useTemplate(${JSON.stringify(t).replace(/"/g, '&quot;')})">
            <h4>${t.nombre} <span>📋</span></h4>
            <p>${truncate(t.contenido, 80)}</p>
        </div>
    `).join('');

    // Historial
    const historyBody = document.getElementById('waHistoryBody');
    historyBody.innerHTML = response.notificaciones.map(n => `
        <tr>
            <td>${n.estudiante_nombre}</td>
            <td>${n.tipo}</td>
            <td>${formatDateShort(n.fecha_envio)} ${new Date(n.fecha_envio).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</td>
            <td>${getBadgeHTML(n.estado)}</td>
        </tr>
    `).join('');
}

async function searchDest() {
    const search = document.getElementById('waSearchDest').value;
    const resultsDiv = document.getElementById('waDestResults');
    
    if (search.length < 2) {
        resultsDiv.style.display = 'none';
        return;
    }

    const response = await apiRequest(`estudiantes.php?search=${encodeURIComponent(search)}`);
    if (!response || !response.data) return;

    resultsDiv.innerHTML = response.data.map(s => `
        <div style="padding:8px 12px; cursor:pointer; border-bottom:1px solid #f1f5f9" onclick="addDest(${JSON.stringify(s).replace(/"/g, '&quot;')})">
            <strong>${s.nombres} ${s.apellidos}</strong> (${s.whatsapp})
        </div>
    `).join('');
    resultsDiv.style.display = 'block';
}

function addDest(s) {
    if (selectedDests.find(d => d.id === s.id)) return;
    
    selectedDests.push(s);
    renderSelectedDests();
    document.getElementById('waSearchDest').value = '';
    document.getElementById('waDestResults').style.display = 'none';
    document.getElementById('previewName').textContent = s.nombres;
    updatePreview();
}

function removeDest(id) {
    selectedDests = selectedDests.filter(d => d.id !== id);
    renderSelectedDests();
    if (selectedDests.length === 0) {
        document.getElementById('previewName').textContent = 'Vista Previa';
    } else {
        document.getElementById('previewName').textContent = selectedDests[0].nombres;
    }
}

function renderSelectedDests() {
    const container = document.getElementById('waSelectedDest');
    container.innerHTML = selectedDests.map(d => `
        <div class="badge badge-info" style="gap:8px">
            ${d.nombres} <span style="cursor:pointer" onclick="removeDest(${d.id})">×</span>
        </div>
    `).join('');
}

function useTemplate(t) {
    document.getElementById('waMessage').value = t.contenido;
    document.getElementById('msgTipo').value = t.nombre.includes('Confirmación') ? 'Confirmacion' : (t.nombre.includes('Recordatorio') ? 'Recordatorio' : 'Nuevo curso');
    updatePreview();
}

function updatePreview() {
    let text = document.getElementById('waMessage').value;
    if (!text) {
        document.getElementById('previewText').textContent = 'Selecciona un destinatario y escribe un mensaje para ver la vista previa aquí...';
        return;
    }

    if (selectedDests.length > 0) {
        const d = selectedDests[0];
        text = text.replace(/\[nombre\]/g, d.nombres)
                   .replace(/\[curso\]/g, 'Excel Avanzado')
                   .replace(/\[monto\]/g, '290.00')
                   .replace(/\[codigo\]/g, 'MAT-045')
                   .replace(/\[fecha\]/g, '15/06/2026');
    }

    // WhatsApp style bold
    const formatted = text.replace(/\*(.*?)\*/g, '<strong>$1</strong>');
    document.getElementById('previewText').innerHTML = formatted.replace(/\n/g, '<br>');
}

async function sendWA() {
    if (selectedDests.length === 0) return showToast('Seleccione al menos un destinatario', 'error');
    if (!document.getElementById('waMessage').value) return showToast('Escriba un mensaje', 'error');

    const btn = document.getElementById('btnSendWA');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Enviando...';

    // Enviando mensajes
    let delay = 0;
    selectedDests.forEach(d => {
        let text = document.getElementById('waMessage').value;
        text = text.replace(/\[nombre\]/g, d.nombres)
                   .replace(/\[curso\]/g, 'Excel Avanzado')
                   .replace(/\[monto\]/g, '290.00')
                   .replace(/\[codigo\]/g, 'MAT-045')
                   .replace(/\[fecha\]/g, '15/06/2026');
        
        const phone = d.whatsapp.replace(/\s+/g, '');
        const encodedText = encodeURIComponent(text);
        
        setTimeout(() => {
            window.open(`https://wa.me/${phone}?text=${encodedText}`, '_blank');
        }, delay);
        delay += 500; // 500ms delay to help avoid popup blockers
    });

    setTimeout(() => {
        showToast(`Mensajes enviados (se abrieron ${selectedDests.length} ventanas de WhatsApp)`, 'success');
        btn.disabled = false;
        btn.innerHTML = '🚀 Enviar WhatsApp';
        document.getElementById('waMessage').value = '';
        selectedDests = [];
        renderSelectedDests();
        updatePreview();
        loadData();
    }, delay + 500);
}
