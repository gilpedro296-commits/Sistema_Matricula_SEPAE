/**
 * Ficha PDF - JavaScript
 */
let currentFichaMatricula = null;

document.addEventListener('DOMContentLoaded', () => {
    loadMatriculas();

    document.getElementById('selectMatricula').addEventListener('change', (e) => {
        if (e.target.value) loadFichaData(e.target.value);
    });

    document.getElementById('btnDownloadPDF').addEventListener('click', () => {
        if (!currentFichaMatricula) return showToast('Seleccione una matrícula primero', 'error');
        showToast('Generando PDF...', 'info');
        
        const element = document.getElementById('pdfPreview');
        const opt = {
            margin:       0.5,
            filename:     `Ficha_${currentFichaMatricula.codigo}.pdf`,
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, useCORS: true },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save().then(() => {
            showToast('PDF descargado exitosamente', 'success');
        });
    });

    document.getElementById('btnSendWA').addEventListener('click', () => {
        if (!currentFichaMatricula) return showToast('Seleccione una matrícula primero', 'error');
        if (!currentFichaMatricula.whatsapp) return showToast('El estudiante no tiene WhatsApp registrado', 'error');
        
        const text = encodeURIComponent(`Hola *${currentFichaMatricula.nombres}*, te enviamos la confirmación de tu matrícula.\n\n` + 
            `*Curso:* ${currentFichaMatricula.curso_nombre}\n` +
            `*Código:* ${currentFichaMatricula.codigo}\n` +
            `*Horario:* ${currentFichaMatricula.horario}\n` +
            `*Monto Pagado/Acordado:* ${formatMoney(currentFichaMatricula.precio)}\n\n` +
            `¡Bienvenido(a) a SEPAE!`);
            
        const phone = currentFichaMatricula.whatsapp.replace(/\s+/g, '');
        window.open(`https://wa.me/${phone}?text=${text}`, '_blank');
    });
});

async function loadMatriculas() {
    const response = await apiRequest('matriculas.php?limit=100');
    if (!response || !response.data) return;

    const select = document.getElementById('selectMatricula');
    select.innerHTML = '<option value="">-- Seleccionar --</option>' + 
        response.data.map(m => `<option value="${m.id}" ${INITIAL_ID == m.id ? 'selected' : ''}>${m.codigo} - ${m.estudiante_nombre}</option>`).join('');

    if (INITIAL_ID) loadFichaData(INITIAL_ID);
}

async function loadFichaData(id) {
    const m = await apiRequest(`matriculas.php?id=${id}`);
    if (!m) return;
    
    currentFichaMatricula = m;

    document.getElementById('pdfCodigo').textContent = m.codigo;
    document.getElementById('pdfFecha').textContent = `Fecha: ${formatDate(m.fecha)}`;
    document.getElementById('pdfEstudiante').textContent = `${m.nombres} ${m.apellidos}`;
    document.getElementById('pdfDni').textContent = m.dni;
    document.getElementById('pdfCorreo').textContent = m.correo || 'No registrado';
    document.getElementById('pdfWhatsApp').textContent = m.whatsapp;
    document.getElementById('pdfCurso').textContent = m.curso_nombre;
    document.getElementById('pdfHorario').textContent = m.horario;
    document.getElementById('pdfModalidad').textContent = m.modalidad;
    document.getElementById('pdfDuracion').textContent = m.duracion;
    document.getElementById('pdfModPago').textContent = m.modalidad_pago;
    document.getElementById('pdfMetodo').textContent = m.metodo_pago;
    document.getElementById('pdfPrecio').textContent = formatMoney(m.precio);

    // Generar QR Code real con datos del estudiante
    const qrContainer = document.getElementById('qrCodeContainer');
    qrContainer.innerHTML = '';
    const qrData = `SEPAE|${m.codigo}|${m.dni}|${m.nombres} ${m.apellidos}|${m.curso_nombre}|${formatDate(m.fecha)}`;
    
    try {
        new QRCode(qrContainer, {
            text: qrData,
            width: 86,
            height: 86,
            colorDark: '#1a3a5c',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    } catch(e) {
        qrContainer.innerHTML = '<span style="font-size:0.6rem; color:#94a3b8;">[QR]</span>';
    }

    document.getElementById('pdfPreview').classList.remove('animate-in');
    void document.getElementById('pdfPreview').offsetWidth;
    document.getElementById('pdfPreview').classList.add('animate-in');
}
