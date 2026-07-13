/**
 * Pagos - JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {
    loadPagos();
    loadFilterCourses();

    document.getElementById('btnSearch').addEventListener('click', loadPagos);
    document.getElementById('searchInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loadPagos();
    });
    document.getElementById('filterEstado').addEventListener('change', loadPagos);
    document.getElementById('filterCurso').addEventListener('change', loadPagos);
    document.getElementById('btnConfirmarPago').addEventListener('click', confirmPago);
});

async function loadFilterCourses() {
    const response = await apiRequest('cursos.php');
    if (response && response.data) {
        const select = document.getElementById('filterCurso');
        response.data.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = c.nombre;
            select.appendChild(opt);
        });
    }
}

async function loadPagos() {
    const search = document.getElementById('searchInput').value;
    const estado = document.getElementById('filterEstado').value;
    const cursoId = document.getElementById('filterCurso').value;
    const desde = document.getElementById('filterDesde').value;
    const hasta = document.getElementById('filterHasta').value;
    const tbody = document.getElementById('pagosTableBody');

    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:40px"><div class="spinner"></div></td></tr>';

    const url = `pagos.php?search=${encodeURIComponent(search)}&estado=${encodeURIComponent(estado)}&curso_id=${cursoId}&desde=${desde}&hasta=${hasta}`;
    const response = await apiRequest(url);
    
    if (!response || !response.data) return;

    // Actualizar KPIs
    document.getElementById('kpiCobrado').textContent = formatMoney(response.kpis.cobrado);
    document.getElementById('kpiPorCobrar').textContent = formatMoney(response.kpis.por_cobrar);
    document.getElementById('kpiWARecordatorios').textContent = response.kpis.wa_recordatorios;

    tbody.innerHTML = response.data.map(p => `
        <tr class="animate-in">
            <td style="font-weight:700">${p.codigo_recibo}</td>
            <td>
                <div style="font-weight:600">${p.estudiante_nombre}</div>
                <div style="font-size:0.75rem;color:var(--text-secondary)">Matrícula: ${p.matricula_codigo}</div>
            </td>
            <td>${truncate(p.concepto, 20)}</td>
            <td style="font-weight:700">${formatMoney(p.monto)}</td>
            <td>${formatDate(p.fecha_vencimiento)}</td>
            <td>${getBadgeHTML(p.estado)}</td>
            <td style="text-align: right;">
                <div style="display:flex;gap:5px;justify-content:flex-end">
                    ${p.estado !== 'Pagado' ? `
                        <button class="btn-icon" title="Registrar Pago" onclick="openPagoModal(${JSON.stringify(p).replace(/"/g, '&quot;')})">💰</button>
                        <button class="btn-icon" title="Enviar Recordatorio WA" onclick="sendReminder('${p.whatsapp}', '${p.estudiante_nombre}', '${p.monto}')">💬</button>
                    ` : `
                        <button class="btn-icon" title="Descargar Recibo" onclick="downloadRecibo(${JSON.stringify(p).replace(/"/g, '&quot;')})">📄</button>
                    `}
                </div>
            </td>
        </tr>
    `).join('');
}

function downloadRecibo(p) {
    showToast('Generando recibo PDF...', 'info');
    
    // Poblar plantilla
    document.getElementById('rect_numero').textContent = p.codigo_recibo;
    document.getElementById('rect_fecha').textContent = formatDate(p.fecha_pago || p.updated_at || p.fecha_vencimiento);
    document.getElementById('rect_estudiante').textContent = p.estudiante_nombre;
    document.getElementById('rect_matricula').textContent = p.matricula_codigo;
    document.getElementById('rect_concepto').textContent = p.concepto;
    document.getElementById('rect_metodo').textContent = p.metodo || 'No registrado';
    document.getElementById('rect_monto').textContent = formatMoney(p.monto);

    const element = document.getElementById('receiptTemplate');
    element.style.display = 'block';

    const opt = {
        margin:       0.5,
        filename:     `Recibo_${p.codigo_recibo}.pdf`,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        element.style.display = 'none';
        showToast('Recibo descargado', 'success');
    }).catch(err => {
        element.style.display = 'none';
        showToast('Error al generar PDF', 'error');
    });
}

function openPagoModal(p) {
    document.getElementById('pagoId').value = p.id;
    document.getElementById('pagoDetails').innerHTML = `
        <div class="summary-list">
            <li><span class="label">Recibo:</span> <span class="value">${p.codigo_recibo}</span></li>
            <li><span class="label">Estudiante:</span> <span class="value">${p.estudiante_nombre}</span></li>
            <li><span class="label">Concepto:</span> <span class="value">${p.concepto}</span></li>
            <li><span class="label">Monto:</span> <span class="value success">${formatMoney(p.monto)}</span></li>
        </div>
    `;
    openModal('modalPago');
}

async function confirmPago() {
    const form = document.getElementById('pagoForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    data.estado = 'Pagado';

    const response = await apiRequest('pagos.php', 'PUT', data);
    if (response && response.success) {
        showToast('Pago registrado correctamente');
        closeModal('modalPago');
        loadPagos();
    } else {
        showToast(response.error || 'Error al registrar pago', 'error');
    }
}

function sendReminder(phone, name, amount) {
    showToast(`Enviando recordatorio de ${formatMoney(amount)} a ${name}...`, 'info');
    const message = encodeURIComponent(`Hola *${name}*, te recordamos que tienes una cuota pendiente de *${formatMoney(amount)}*. Por favor, realiza el pago para evitar recargos. ¡Gracias!`);
    window.open(`https://wa.me/${phone.replace(/\s+/g, '')}?text=${message}`, '_blank');
}
