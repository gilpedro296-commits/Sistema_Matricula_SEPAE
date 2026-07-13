/**
 * Asistente IA - JavaScript
 */
let currentIAStudent = null;

document.addEventListener('DOMContentLoaded', () => {
    loadDesertionAlerts();

    document.getElementById('iaSearchStudent').addEventListener('input', debounce(searchStudent, 300));
    document.getElementById('btnAnalizar').addEventListener('click', runAnalysis);
    document.getElementById('btnSendIAChat').addEventListener('click', sendIAChat);
});

async function loadDesertionAlerts() {
    const response = await apiRequest('reportes.php?action=ia');
    if (!response || !response.alertas_desercion) return;

    const list = document.getElementById('iaDesertionList');
    list.innerHTML = response.alertas_desercion.map(a => `
        <div class="desertion-card animate-in">
            <h4>${a.nivel === 'Alto' ? '🔴' : '🟡'} ${a.nombre}</h4>
            <p>${a.descripcion}</p>
            <div class="desertion-bar">
                <div class="desertion-bar-fill" style="width: ${a.nivel === 'Alto' ? '85%' : '50%'}; background: ${a.nivel === 'Alto' ? 'var(--color-danger)' : 'var(--color-warning)'}"></div>
            </div>
            <div style="display:flex; gap:5px">
                <button class="btn btn-sm btn-outline" style="flex:1" onclick="selectIAStudent({id:${a.estudiante_id}, nombres:'${a.nombre.split(' ')[0]}', apellidos:'${a.nombre.split(' ').slice(1).join(' ')}'})">Analizar</button>
                <button class="btn btn-sm btn-wa" onclick="contactIAStudentWA(${a.estudiante_id}, '${a.nombre}')">WA</button>
            </div>
        </div>
    `).join('');
}

async function searchStudent() {
    const search = document.getElementById('iaSearchStudent').value;
    const store = document.getElementById('iaSearchStore');

    if (search.length < 2) {
        store.style.display = 'none';
        return;
    }

    const response = await apiRequest(`estudiantes.php?search=${encodeURIComponent(search)}`);
    if (!response || !response.data) return;

    store.innerHTML = response.data.map(s => `
        <div style="padding:10px; cursor:pointer; border-bottom:1px solid #f1f5f9" onclick="selectIAStudent(${JSON.stringify(s).replace(/"/g, '&quot;')})">
            ${s.nombres} ${s.apellidos} (${s.dni})
        </div>
    `).join('');
    store.style.display = 'block';
}

function selectIAStudent(s) {
    currentIAStudent = s;
    document.getElementById('iaStudentName').textContent = `${s.nombres} ${s.apellidos}`;
    document.getElementById('selectedStudentIA').style.display = 'block';
    document.getElementById('iaSearchStore').style.display = 'none';
    document.getElementById('iaSearchStudent').value = '';
    document.getElementById('btnAnalizar').disabled = false;
    
    // Reset results if showing another student
    document.getElementById('iaResults').style.display = 'none';
    document.getElementById('iaPlaceholder').style.display = 'flex';
}

async function runAnalysis() {
    const btn = document.getElementById('btnAnalizar');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Analizando perfil...';

    const response = await apiRequest(`reportes.php?action=ia&estudiante_id=${currentIAStudent.id}`);
    
    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '🤖 Iniciar Análisis IA';
        
        if (!response) return;

        document.getElementById('iaPlaceholder').style.display = 'none';
        document.getElementById('iaResults').style.display = 'block';

        // Métricas
        document.getElementById('mRetencion').textContent = response.metricas.retencion;
        document.getElementById('mPerfil').textContent = response.metricas.perfil_ti;
        document.getElementById('mOportunidad').textContent = response.metricas.oportunidad;

        // Recomendaciones
        const recDiv = document.getElementById('iaRecomendaciones');
        recDiv.innerHTML = response.recomendados.map(c => `
            <div class="course-rec-card">
                <div class="course-rec-icon">🎓</div>
                <div class="course-rec-info">
                    <h4>${c.nombre}</h4>
                    <p>${formatMoney(c.precio)} | Inicio próximo mes</p>
                </div>
                <div class="course-rec-match">${Math.floor(Math.random() * 15 + 80)}% match</div>
            </div>
        `).join('');

        // Add welcome message to chat
        const chatBody = document.getElementById('iaChatBody');
        chatBody.innerHTML = `
            <div class="ia-bubble ia-bubble-bot">
                He analizado el perfil de <strong>${currentIAStudent.nombres}</strong>. 
                Tiene un alto potencial en áreas de TI. Sugiero ofrecerle <strong>${response.recomendados[0]?.nombre || 'Ciberseguridad'}</strong>.
            </div>
        `;
    }, 1200);
}

function sendIAChat() {
    const input = document.getElementById('iaChatInput');
    const msg = input.value;
    if (!msg) return;

    const chatBody = document.getElementById('iaChatBody');
    
    // User message
    const userDiv = document.createElement('div');
    userDiv.className = 'ia-bubble ia-bubble-user';
    userDiv.textContent = msg;
    chatBody.appendChild(userDiv);
    
    input.value = '';
    chatBody.scrollTop = chatBody.scrollHeight;

    // Bot response
    setTimeout(() => {
        const botDiv = document.createElement('div');
        botDiv.className = 'ia-bubble ia-bubble-bot';
        botDiv.innerHTML = 'Estoy procesando tu consulta. Según mis datos, este estudiante prefiere la modalidad presencial y horarios nocturnos.';
        chatBody.appendChild(botDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
    }, 1000);
}

async function contactIAStudentWA(estudiante_id, nombre) {
    showToast('Obteniendo información de contacto...', 'info');
    const response = await apiRequest(`estudiantes.php?id=${estudiante_id}`);
    if (response && response.whatsapp) {
        const phone = response.whatsapp.replace(/\s+/g, '');
        const text = encodeURIComponent(`Hola *${nombre}*, notamos que has estado ausente recientemente. ¿En qué podemos ayudarte para que continúes con tu formación en SEPAE?`);
        window.open(`https://wa.me/${phone}?text=${text}`, '_blank');
    } else {
        showToast('El estudiante no tiene WhatsApp registrado', 'error');
    }
}
