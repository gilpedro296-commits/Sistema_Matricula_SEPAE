/**
 * Dashboard - JavaScript
 * Versión corregida y mejorada con Chart.js
 */

let matriculaChart = null;

document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
    document.getElementById('headerDate').textContent = getCurrentMonthYear();
    
    // Notificaciones Toggle
    const btnNotif = document.getElementById('btnNotificaciones');
    const panelNotif = document.getElementById('notificationsPanel');
    if (btnNotif && panelNotif) {
        btnNotif.addEventListener('click', (e) => {
            e.stopPropagation();
            panelNotif.style.display = panelNotif.style.display === 'none' ? 'block' : 'none';
        });
        document.addEventListener('click', (e) => {
            if (!panelNotif.contains(e.target) && e.target !== btnNotif) {
                panelNotif.style.display = 'none';
            }
        });
    }
});

async function runAutomation() {
    showToast('Iniciando proceso de automatización...', 'info');
    const response = await apiRequest('automatizacion.php?action=procesar');
    if (response && response.success) {
        const r = response.results;
        showToast(`Automatización completa: ${r.recordatorios} recordatorios, ${r.nuevos_cursos} sugerencias IA.`, 'success');
        loadDashboard();
    } else {
        showToast('Error al ejecutar automatización', 'error');
    }
}

async function loadDashboard() {
    const data = await apiRequest('reportes.php?action=dashboard');
    if (!data) return;

    // KPIs
    animateNumber('kpiMatriculas', data.matriculas_mes || 0);
    const matSub = document.getElementById('kpiMatSub');
    if (matSub) {
        matSub.innerHTML = `↑ ${Math.abs(data.matriculas_porcentaje || 0)}% vs anterior`;
        matSub.className = `kpi-sub ${(data.matriculas_porcentaje || 0) >= 0 ? 'up' : 'down'}`;
    }

    animateNumber('kpiEstudiantes', data.estudiantes_activos || 0);
    const estSub = document.getElementById('kpiEstSub');
    if (estSub) estSub.textContent = `↑ ${data.estudiantes_nuevos || 0} nuevos`;

    animateNumber('kpiWA', data.wa_hoy || 0);
    const waSub = document.getElementById('kpiWASub');
    if (waSub) waSub.innerHTML = `🟢 Entrega ${data.wa_entrega || 100}%`;

    animateNumber('kpiPagos', data.pagos_pendientes || 0);

    // Últimas matrículas
    if (data.ultimas_matriculas) {
        const mappedMat = data.ultimas_matriculas.map(m => ({
            estudiante_nombre: m.estudiante,
            curso_nombre: m.curso,
            estado: m.estado
        }));
        renderMatriculasTable(mappedMat);
    }

    // WA recientes
    renderWARecientes(data.wa_recientes);

    // Alertas IA
    renderAlertasIA(data.alertas_ia);

    // Cursos ocupación
    if (data.cursos_ocupacion) {
        renderCursosOcupacion(data.cursos_ocupacion);
        // Opcional: Crear gráfico de pastel para ocupación si existe el canvas
        initChart(data.cursos_ocupacion);
    }
}

function renderMatriculasTable(matriculas) {
    const tbody = document.getElementById('ultimasMatriculas');
    if (!tbody) return;
    if (matriculas && matriculas.length > 0) {
        tbody.innerHTML = matriculas.map(m => `
            <tr>
                <td>${truncate(m.estudiante_nombre, 14)}</td>
                <td class="truncate">${truncate(m.curso_nombre, 12)}</td>
                <td>${getBadgeHTML(m.estado)}</td>
            </tr>
        `).join('');
    } else {
        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:#94a3b8">Sin matrículas</td></tr>';
    }
}

function renderWARecientes(waList) {
    const waDiv = document.getElementById('waRecientes');
    if (!waDiv) return;
    if (waList && waList.length > 0) {
        waDiv.innerHTML = waList.map(w => `
            <div class="wa-list-item">
                <span class="wa-list-name">${w.nombre}</span>
                ${getBadgeHTML(w.estado)}
            </div>
        `).join('');
    } else {
        waDiv.innerHTML = '<p style="text-align:center;padding:20px;color:#94a3b8">Sin envíos recientes</p>';
    }
}

function renderAlertasIA(alertas) {
    const alertDiv = document.getElementById('alertasIA');
    if (!alertDiv) return;
    if (alertas && alertas.length > 0) {
        alertDiv.innerHTML = alertas.map(a => {
            let iconClass = 'ia';
            let icon = '🤖';
            if (a.nivel === 'Alto') { iconClass = 'alto'; icon = '⚠️'; }
            else if (a.tipo && a.tipo.includes('WA')) { iconClass = 'wa'; icon = '💬'; }
            return `
                <div class="alert-item">
                    <div class="alert-icon ${iconClass}">${icon}</div>
                    <div class="alert-text">${a.descripcion}</div>
                    ${getBadgeHTML(a.nivel)}
                </div>
            `;
        }).join('');
    } else {
        alertDiv.innerHTML = '<p style="text-align:center;padding:20px;color:#94a3b8">Sin alertas pendientes</p>';
    }
}

function renderCursosOcupacion(cursos) {
    const cursosDiv = document.getElementById('cursosOcupacion');
    if (!cursosDiv) return;
    if (cursos && cursos.length > 0) {
        cursosDiv.innerHTML = cursos.map(c => {
            const inscritos = c.inscritos || (c.cupos_total - c.cupos_disponibles);
            const pct = Math.round((inscritos / c.cupos_total) * 100);
            const fillClass = pct >= 80 ? 'high' : (pct >= 50 ? 'medium' : 'low');
            return `
                <div class="progress-item animate-in">
                    <div class="progress-header">
                        <span class="prog-label">${c.nombre}</span>
                        <span class="prog-value" style="color:${c.color || '#2563eb'}">${inscritos}/${c.cupos_total}</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill ${fillClass}" style="width:${pct}%;background:${c.color || '#2563eb'}"></div>
                    </div>
                </div>
            `;
        }).join('');
    }
}

async function sortDashboardMatriculas(dir) {
    const data = await apiRequest(`matriculas.php?limit=5&sort=m.fecha&order=${dir}`);
    if (data && data.data) {
        const mapped = data.data.map(m => ({
            estudiante_nombre: m.estudiante_nombre,
            curso_nombre: m.curso_nombre,
            estado: m.estado
        }));
        renderMatriculasTable(mapped);
    }
}

async function sortDashboardMatriculasBy(col) {
    // Implementación simple de toggle
    const dir = this.lastDir === 'DESC' ? 'ASC' : 'DESC';
    this.lastDir = dir;
    const data = await apiRequest(`matriculas.php?limit=5&sort=${col}&order=${dir}`);
    if (data && data.data) {
        const mapped = data.data.map(m => ({
            estudiante_nombre: m.estudiante_nombre,
            curso_nombre: m.curso_nombre,
            estado: m.estado
        }));
        renderMatriculasTable(mapped);
    }
}

async function sortDashboardCursos(col, dir) {
    const response = await apiRequest(`cursos.php?sort=${col}&order=${dir}`);
    if (response && response.data) {
        renderCursosOcupacion(response.data.slice(0, 4));
    }
}

function initChart(cursos) {
    const ctx = document.getElementById('matriculaChart');
    if (!ctx) return;

    if (matriculaChart) matriculaChart.destroy();

    const labels = cursos.map(c => c.nombre);
    const values = cursos.map(c => c.inscritos || (c.cupos_total - c.cupos_disponibles));
    const colors = cursos.map(c => c.color || '#2563eb');

    matriculaChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: colors,
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: { size: 11 }
                    }
                }
            },
            cutout: '70%'
        }
    });
}

function animateNumber(elementId, target) {
    const el = document.getElementById(elementId);
    if (!el) return;
    let current = 0;
    const duration = 1000;
    const steps = 30;
    const increment = target / steps;
    const stepTime = duration / steps;
    
    const interval = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(interval);
        }
        el.textContent = Math.floor(current);
    }, stepTime);
}
