/**
 * Reportes - JavaScript
 * Versión mejorada con Chart.js
 */
let ingresosChart = null;

document.addEventListener('DOMContentLoaded', () => {
    loadReporte();
    document.getElementById('btnFiltrar').addEventListener('click', loadReporte);
    
    // Export buttons
    document.getElementById('btnExportExcel').addEventListener('click', exportExcel);
    document.getElementById('btnExportPDF').addEventListener('click', exportPDF);
    document.getElementById('btnExportWA').addEventListener('click', exportWA);
});

async function loadReporte() {
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;

    const response = await apiRequest(`reportes.php?action=reportes&desde=${desde}&hasta=${hasta}`);
    if (!response) return;

    // KPIs
    document.getElementById('totalMatriculas').textContent = response.resumen.total_matriculas;
    document.getElementById('ingresosTotales').textContent = formatMoney(response.resumen.ingresos_totales);
    document.getElementById('waEnviados').textContent = response.resumen.wa_enviados;
    document.getElementById('tasaRetencion').textContent = response.resumen.tasa_retencion + '%';

    // KPIs Sistema
    document.getElementById('kpiEntregaWA').textContent = response.kpis.entrega_wa + '%';
    document.getElementById('kpiPrecisionIA').textContent = response.kpis.precision_ia + '%';
    document.getElementById('kpiFichas').textContent = response.kpis.fichas_generadas;
    document.getElementById('kpiTiempo').textContent = response.kpis.tiempo_matricula;

    // Inicializar Gráfico de Ingresos por Programa
    if (response.por_programa) {
        initIngresosChart(response.por_programa);
    }
}

function initIngresosChart(data) {
    const ctx = document.getElementById('ingresosChartCanvas');
    if (!ctx) return;

    if (ingresosChart) ingresosChart.destroy();

    const labels = data.map(p => p.nombre);
    const values = data.map(p => parseFloat(p.ingresos));
    const colors = data.map(p => p.color || '#2563eb');

    ingresosChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Ingresos (S/.)',
                data: values,
                backgroundColor: colors,
                borderRadius: 6,
                borderWidth: 0
            }]
        },
        options: {
            indexAxis: 'y', // Barras horizontales
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { display: false }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });
}

async function exportExcel() {
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;
    showToast('Generando Excel...', 'info');
    
    const response = await apiRequest(`reportes.php?action=reportes&desde=${desde}&hasta=${hasta}`);
    if (!response) return;
    
    // BOM para UTF-8
    const BOM = '\uFEFF';
    
    let csv = '';
    // Encabezado del reporte
    csv += '"SEPAE - Centro de Certificación en TI"\n';
    csv += '"Reporte de Gestión Académica y Financiera"\n';
    csv += `"Período: ${desde} al ${hasta}"\n`;
    csv += `"Generado: ${new Date().toLocaleString('es-PE')}"\n`;
    csv += '\n';
    
    // Resumen General
    csv += '"=== RESUMEN GENERAL ==="\n';
    csv += '"Indicador","Valor"\n';
    csv += `"Total Matrículas","${response.resumen.total_matriculas}"\n`;
    csv += `"Ingresos Totales","${response.resumen.ingresos_totales}"\n`;
    csv += `"WA Enviados","${response.resumen.wa_enviados}"\n`;
    csv += `"Tasa de Retención","${response.resumen.tasa_retencion}%"\n`;
    csv += '\n';
    
    // Detalle por programa
    csv += '"=== INGRESOS POR PROGRAMA ==="\n';
    csv += '"Programa","Matrículas","Ingresos (S/.)"\n';
    
    let totalMat = 0;
    let totalIng = 0;
    response.por_programa.forEach(p => {
        const mat = parseInt(p.total_matriculas) || 0;
        const ing = parseFloat(p.ingresos) || 0;
        totalMat += mat;
        totalIng += ing;
        csv += `"${p.nombre}","${mat}","${ing.toFixed(2)}"\n`;
    });
    csv += `"TOTAL","${totalMat}","${totalIng.toFixed(2)}"\n`;
    csv += '\n';
    
    // KPIs de Operación
    csv += '"=== KPIs DE OPERACIÓN ==="\n';
    csv += '"Indicador","Valor"\n';
    csv += `"Entrega WhatsApp","${response.kpis.entrega_wa}%"\n`;
    csv += `"Precisión IA","${response.kpis.precision_ia}%"\n`;
    csv += `"Fichas Generadas","${response.kpis.fichas_generadas}"\n`;
    csv += `"Tiempo Prom. Matrícula","${response.kpis.tiempo_matricula}"\n`;
    
    const blob = new Blob([BOM + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `Reporte_SEPAE_${desde}_${hasta}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    showToast('Excel descargado exitosamente', 'success');
}

async function exportPDF() {
    showToast('Generando PDF detallado...', 'info');
    
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;
    
    const response = await apiRequest(`reportes.php?action=reportes&desde=${desde}&hasta=${hasta}`);
    if (!response) return;
    
    // 1. Crear un iframe oculto para renderizar el PDF sin interferencias del DOM principal
    const iframe = document.createElement('iframe');
    iframe.style.position = 'absolute';
    iframe.style.width = '800px';
    iframe.style.height = '1200px';
    iframe.style.left = '-10000px';
    iframe.style.top = '0';
    iframe.style.visibility = 'hidden';
    document.body.appendChild(iframe);
    
    const doc = iframe.contentWindow.document;
    
    // 2. Obtener y poblar el contenido de la plantilla
    const template = document.getElementById('reportPDFTemplate').innerHTML;
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = template;
    
    tempDiv.querySelector('#rpt_periodo').textContent = `Período: ${desde} al ${hasta}`;
    tempDiv.querySelector('#rpt_generado').textContent = `Generado: ${new Date().toLocaleString('es-PE')}`;
    tempDiv.querySelector('#rpt_matriculas').textContent = response.resumen.total_matriculas;
    tempDiv.querySelector('#rpt_ingresos').textContent = formatMoney(response.resumen.ingresos_totales);
    tempDiv.querySelector('#rpt_wa').textContent = response.resumen.wa_enviados;
    tempDiv.querySelector('#rpt_retencion').textContent = response.resumen.tasa_retencion + '%';
    
    const tbody = tempDiv.querySelector('#rpt_programas_body');
    let totalMat = 0;
    let totalIng = 0;
    tbody.innerHTML = response.por_programa.map((p, i) => {
        const mat = parseInt(p.total_matriculas) || 0;
        const ing = parseFloat(p.ingresos) || 0;
        totalMat += mat;
        totalIng += ing;
        const bg = i % 2 === 0 ? '#ffffff' : '#f8fafc';
        return `<tr>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; background:${bg};">
                <span style="display:inline-block; width:10px; height:10px; border-radius:2px; background:${p.color || '#2563eb'}; margin-right:6px;"></span>
                ${p.nombre}
            </td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; text-align:center; background:${bg};">${mat}</td>
            <td style="padding:8px 12px; border:1px solid #e2e8f0; text-align:right; background:${bg}; font-weight:600;">${formatMoney(ing)}</td>
        </tr>`;
    }).join('');
    
    tempDiv.querySelector('#rpt_total_mat').textContent = totalMat;
    tempDiv.querySelector('#rpt_total_ing').textContent = formatMoney(totalIng);
    tempDiv.querySelector('#rpt_kpi_wa').textContent = response.kpis.entrega_wa + '%';
    tempDiv.querySelector('#rpt_kpi_ia').textContent = response.kpis.precision_ia + '%';
    tempDiv.querySelector('#rpt_kpi_fichas').textContent = response.kpis.fichas_generadas;
    tempDiv.querySelector('#rpt_kpi_tiempo').textContent = response.kpis.tiempo_matricula;
    
    // Escribir el documento en el iframe con estilos mínimos necesarios
    doc.open();
    doc.write(`
        <html>
            <head>
                <style>
                    body { background: white; margin: 0; padding: 0; }
                    table { width: 100%; border-collapse: collapse; }
                </style>
            </head>
            <body>
                <div style="width: 650px; padding: 40px; font-family: 'Segoe UI', Arial, sans-serif; background: white; color: #1a1a2e;">
                    ${tempDiv.innerHTML}
                </div>
            </body>
        </html>
    `);
    doc.close();
    
    // 3. Esperar renderizado y capturar
    await new Promise(resolve => setTimeout(resolve, 300));
    
    const opt = {
        margin:       0.3,
        filename:     `Reporte_SEPAE_${desde}_${hasta}.pdf`,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, logging: false },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    
    try {
        await html2pdf().set(opt).from(doc.body).save();
        showToast('PDF detallado descargado', 'success');
    } catch (err) {
        console.error('PDF Error:', err);
        showToast('Error al generar PDF', 'error');
    } finally {
        document.body.removeChild(iframe);
    }
}

function exportWA() {
    const totalMat = document.getElementById('totalMatriculas').textContent;
    const ingresos = document.getElementById('ingresosTotales').textContent;
    const retencion = document.getElementById('tasaRetencion').textContent;
    const waEnviados = document.getElementById('waEnviados').textContent;
    
    const text = encodeURIComponent(`📊 *Resumen de Reporte SEPAE*\n\n` + 
        `*Total Matrículas:* ${totalMat}\n` +
        `*Ingresos Totales:* ${ingresos}\n` +
        `*Tasa Retención:* ${retencion}\n` +
        `*WA Enviados:* ${waEnviados}\n\n` +
        `Revisa el dashboard para más detalles.`);
        
    window.open(`https://wa.me/?text=${text}`, '_blank');
}
