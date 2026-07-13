/**
 * Nueva Matrícula - JavaScript
 */
let selectedStudent = null;
let selectedCourse = null;
let currentStep = 1;

document.addEventListener('DOMContentLoaded', () => {
    loadCourses();

    // Eventos Paso 1
    document.getElementById('btnSearchStudent').addEventListener('click', searchStudent);
    document.getElementById('studentSearch').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') searchStudent();
    });
    document.getElementById('btnNewStudent').addEventListener('click', () => {
        document.getElementById('newStudentForm').style.display = 'block';
        document.getElementById('studentResults').style.display = 'none';
        document.getElementById('selectedStudentInfo').style.display = 'none';
        selectedStudent = null;
        updateNavButtons();
    });
    document.getElementById('btnSaveStudent').addEventListener('click', saveNewStudent);

    // Eventos Paso 3
    document.getElementById('modalidadPago').addEventListener('change', updatePagoSummary);

    // Confirmar
    document.getElementById('btnConfirmar').addEventListener('click', finalizeMatricula);
});

async function searchStudent() {
    const search = document.getElementById('studentSearch').value;
    if (search.length < 2) return showToast('Ingrese al menos 2 caracteres', 'info');

    const resultsDiv = document.getElementById('studentResults');
    resultsDiv.innerHTML = '<div class="spinner"></div>';
    resultsDiv.style.display = 'block';
    document.getElementById('newStudentForm').style.display = 'none';

    const response = await apiRequest(`estudiantes.php?search=${encodeURIComponent(search)}`);
    
    if (!response || !response.data || response.data.length === 0) {
        resultsDiv.innerHTML = '<p style="padding:10px;color:var(--text-secondary)">No se encontraron estudiantes.</p>';
        return;
    }

    resultsDiv.innerHTML = response.data.map(s => `
        <div class="card" style="cursor:pointer;padding:12px;margin-bottom:8px" onclick="selectStudent(${JSON.stringify(s).replace(/"/g, '&quot;')})">
            <div style="font-weight:700">${s.nombres} ${s.apellidos}</div>
            <div style="font-size:0.8rem;color:var(--text-secondary)">DNI: ${s.dni} | WhatsApp: ${s.whatsapp}</div>
        </div>
    `).join('');
}

function selectStudent(student) {
    selectedStudent = student;
    document.getElementById('selectedStudentName').textContent = `${student.nombres} ${student.apellidos}`;
    document.getElementById('selectedStudentInfo').style.display = 'block';
    document.getElementById('studentResults').style.display = 'none';
    document.getElementById('newStudentForm').style.display = 'none';
    
    // IA Recommendation logic
    loadIARecommendations(student.id);

    updateNavButtons();
}

async function loadIARecommendations(studentId) {
    const iaDiv = document.getElementById('iaRecommendation');
    const iaList = document.getElementById('iaRecList');
    
    iaDiv.style.display = 'block';
    iaList.innerHTML = '<div class="spinner"></div> Analizando perfil...';

    const response = await apiRequest(`reportes.php?action=ia&estudiante_id=${studentId}`);
    
    if (response && response.recomendados && response.recomendados.length > 0) {
        iaList.innerHTML = response.recomendados.map(c => `
            <div class="ia-rec-item" onclick="selectRecommendedCourse(${JSON.stringify(c).replace(/"/g, '&quot;')})">
                <span class="ia-sparkle">✨</span>
                <div>
                    <div style="font-weight:700; font-size:0.85rem">${c.nombre}</div>
                    <div style="font-size:0.75rem; color:var(--text-secondary)">Ideal para su perfil TI</div>
                </div>
            </div>
        `).join('');
    } else {
        iaList.innerHTML = '<p style="font-size:0.8rem; padding:10px">No hay recomendaciones específicas por ahora.</p>';
    }
}

function selectRecommendedCourse(course) {
    // Jump to step 2 and select this course
    nextStep(2);
    // Wait for courses to be loaded if not yet
    const checkCourse = setInterval(() => {
        const el = document.getElementById(`course-${course.id}`);
        if (el) {
            el.click();
            clearInterval(checkCourse);
            showToast(`IA sugiere: ${course.nombre}`, 'ia');
        }
    }, 100);
}

async function saveNewStudent() {
    const form = document.getElementById('newStudentForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    if (!data.dni || !data.nombres || !data.apellidos || !data.whatsapp) {
        return showToast('DNI, Nombres, Apellidos y WhatsApp son obligatorios', 'error');
    }

    if (!validateDNI(data.dni)) {
        return showToast('El DNI debe tener exactamente 8 dígitos', 'warning');
    }

    if (!validateWhatsApp(data.whatsapp)) {
        return showToast('WhatsApp inválido. Use formato +51999999999 (9 dígitos tras el código)', 'warning');
    }

    const response = await apiRequest('estudiantes.php', 'POST', data);
    if (response && response.success) {
        showToast('Estudiante registrado', 'success');
        data.id = response.id;
        selectStudent(data);
    } else {
        showToast(response.error || 'Error al guardar', 'error');
    }
}

async function loadCourses() {
    const response = await apiRequest('cursos.php');
    if (!response || !response.data) return;

    const courseList = document.getElementById('courseList');
    courseList.innerHTML = response.data.map(c => `
        <div class="card course-card" id="course-${c.id}" onclick="selectCourse(${JSON.stringify(c).replace(/"/g, '&quot;')})" style="border-left:5px solid ${c.color}">
            <div class="card-title" style="margin-bottom:8px">${c.nombre}</div>
            <div style="font-size:0.85rem;margin-bottom:4px">📅 ${c.horario}</div>
            <div style="font-size:0.85rem;margin-bottom:4px">🏷️ ${formatMoney(c.precio)}</div>
            <div style="font-size:0.8rem;color:var(--text-secondary)">Cupos: ${c.cupos_disponibles}/${c.cupos_total}</div>
        </div>
    `).join('');
}

function selectCourse(course) {
    selectedCourse = course;
    document.querySelectorAll('.course-card').forEach(el => el.classList.remove('active-course'));
    document.getElementById(`course-${course.id}`).classList.add('active-course');
    
    // Inline CSS for active course
    document.getElementById(`course-${course.id}`).style.boxShadow = '0 0 0 2px var(--sidebar-active)';
    
    updatePagoSummary();
    updateNavButtons();
}

function updatePagoSummary() {
    if (!selectedCourse) return;
    
    const mod = document.getElementById('modalidadPago').value;
    const total = selectedCourse.precio;
    let cuotasText = '1 cuota';
    
    if (mod === '2 cuotas') {
        cuotasText = `2 cuotas de ${formatMoney(total / 2)}`;
    } else if (mod === '3 cuotas') {
        cuotasText = `3 cuotas de ${formatMoney(total / 3)}`;
    }

    document.getElementById('pagoTotal').textContent = formatMoney(total);
    document.getElementById('pagoCuotas').textContent = cuotasText;
}

function updateNavButtons() {
    document.getElementById('next1').disabled = !selectedStudent;
    document.getElementById('next2').disabled = !selectedCourse;
}

function nextStep(step) {
    document.querySelectorAll('.step-content').forEach(el => el.style.display = 'none');
    document.getElementById(`step${step}`).style.display = 'block';
    
    document.querySelectorAll('.step-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.step-btn[data-step="${step}"]`).classList.add('active');
    
    if (step === 4) populateResumen();
    currentStep = step;
    window.scrollTo(0, 0);
}

function prevStep(step) {
    nextStep(step);
}

function populateResumen() {
    document.getElementById('resumenEstudiante').textContent = `${selectedStudent.nombres} ${selectedStudent.apellidos}`;
    document.getElementById('resumenCurso').textContent = selectedCourse.nombre;
    document.getElementById('resumenHorario').textContent = selectedCourse.horario;
    document.getElementById('resumenModPago').textContent = document.getElementById('modalidadPago').value;
    document.getElementById('resumenMetPago').textContent = document.getElementById('metodoPago').value;
    document.getElementById('resumenMonto').textContent = formatMoney(selectedCourse.precio);
}

async function finalizeMatricula() {
    const btn = document.getElementById('btnConfirmar');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Procesando...';

    const data = {
        estudiante_id: selectedStudent.id,
        curso_id: selectedCourse.id,
        modalidad_pago: document.getElementById('modalidadPago').value,
        metodo_pago: document.getElementById('metodoPago').value,
        enviar_confirmacion: document.getElementById('notifyConfirm').checked ? 1 : 0,
        recordatorio_pago: document.getElementById('notifyReminder').checked ? 1 : 0
    };

    const response = await apiRequest('matriculas.php', 'POST', data);
    
    if (response && response.success) {
        showToast('¡Matrícula exitosa!', 'success');
        setTimeout(() => {
            window.location.href = `ficha-pdf.php?id=${response.id}&new=1`;
        }, 1500);
    } else {
        showToast(response.error || 'Error al procesar matrícula', 'error');
        btn.disabled = false;
        btn.textContent = '🚀 Confirmar Matrícula';
    }
}
