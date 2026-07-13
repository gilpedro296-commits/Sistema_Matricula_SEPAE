/**
 * Sistema de Matrículas SEPAE
 * JavaScript Principal - Navegación, Utils, Global
 */

const BASE_URL = '/Sistema_Matriculas_SEPAE';

// ============================================
// Sidebar Mobile Toggle
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        });

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            });
        }
    }

    // Animate elements
    document.querySelectorAll('.card, .kpi-card').forEach((el, i) => {
        el.style.animationDelay = `${i * 0.05}s`;
    });
});

// ============================================
// Toast Notifications
// ============================================
function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// ============================================
// API Helper
// ============================================
async function apiRequest(endpoint, method = 'GET', data = null) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json' }
    };
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }

    let url = `${BASE_URL}/api/${endpoint}`;
    if (data && method === 'GET') {
        const params = new URLSearchParams(data);
        url += '?' + params.toString();
    }

    try {
        const response = await fetch(url, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        showToast('Error de conexión', 'error');
        return null;
    }
}

// = ============================================
// Validators
// ============================================
function validateDNI(dni) {
    return /^\d{8}$/.test(dni);
}

function validateWhatsApp(wa) {
    // Expresión regular: debe empezar con +, seguido de código país, y terminar en 9 dígitos
    // Ejemplo: +51912345678
    return /^\+\d{1,4}\d{9}$/.test(wa.replace(/\s/g, ''));
}

// ============================================
// Formatters
// ============================================
function formatMoney(amount) {
    return 'S/. ' + parseFloat(amount).toLocaleString('es-PE', { minimumFractionDigits: 2 });
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function formatDateShort(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit' });
}

// ============================================
// Badge HTML Generator
// ============================================
function getBadgeHTML(text, type = '') {
    const badgeType = type || text.toLowerCase().replace(/\s/g, '-');
    return `<span class="badge badge-${badgeType}">${text}</span>`;
}

// ============================================
// Debounce
// ============================================
function debounce(func, wait = 300) {
    let timeout;
    return function executedFunction(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

// ============================================
// Modal
// ============================================
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('active');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('active');
}

// ============================================
// Month name helper
// ============================================
function getCurrentMonthYear() {
    const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const d = new Date();
    return months[d.getMonth()] + ' ' + d.getFullYear();
}

// ============================================
// Truncate text
// ============================================
function truncate(text, len = 20) {
    if (!text) return '';
    return text.length > len ? text.substring(0, len) + '...' : text;
}
