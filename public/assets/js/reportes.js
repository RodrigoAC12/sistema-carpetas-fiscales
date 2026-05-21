(function () {
    document.addEventListener('DOMContentLoaded', () => {
        const page = document.body.dataset.page;
        if (page === 'dashboard') initDashboard();
        if (page && page.startsWith('reporte-')) initReporte();
    });

    async function initDashboard() {
        const load = async () => {
            const data = await App.api('/reportes/dashboard');
            document.getElementById('dashTotalCarpetas').textContent = data.resumen.total_carpetas;
            document.getElementById('dashArchivoCentral').textContent = data.resumen.archivo_central;
            document.getElementById('dashPrestadas').textContent = data.resumen.prestadas;
            document.getElementById('dashDesarchivadas').textContent = data.resumen.desarchivadas;
            document.getElementById('dashAlertaVerde').textContent = data.alertas.verde;
            document.getElementById('dashAlertaAmarilla').textContent = data.alertas.amarillo;
            document.getElementById('dashAlertaNaranja').textContent = data.alertas.naranja;
            document.getElementById('dashAlertaRoja').textContent = data.alertas.rojo;

            const body = document.getElementById('dashMovementsBody');
            body.innerHTML = data.ultimos_movimientos.length ? data.ultimos_movimientos.map((item) => `
                <tr>
                    <td>${App.escape(item.fecha_movimiento)}</td>
                    <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                    <td>${App.stateBadge(item.tipo_movimiento)}</td>
                    <td>${App.escape(item.estado_anterior || '')}</td>
                    <td>${App.escape(item.estado_nuevo)}</td>
                    <td>${App.escape(item.usuario_responsable)}</td>
                </tr>
            `).join('') : App.emptyRow(6);
        };

        document.getElementById('btnSendReminders')?.addEventListener('click', async () => {
            try {
                const result = await App.api('/notificaciones/enviar-recordatorios', { method: 'POST', data: {} });
                App.toast(`Recordatorios simulados: ${result.total_enviadas}. Omitidos: ${result.total_omitidas}.`, 'Notificaciones');
                await load();
            } catch (error) {
                App.toast(error.message, 'Notificaciones');
            }
        });

        await load();
    }

    async function initReporte() {
        const panel = document.querySelector('.report-panel');
        if (!panel) return;
        const type = panel.dataset.reportType;
        const form = document.querySelector('.report-filter-form');
        const body = document.getElementById('reportBody');
        const fiscaliaSelect = document.querySelector('.report-fiscalia');
        const despachoSelect = document.querySelector('.report-despacho');
        let rows = [];

        if (fiscaliaSelect) {
            await App.loadFiscalias(fiscaliaSelect, { includeAll: true });
            fiscaliaSelect.addEventListener('change', () => App.loadDespachos(despachoSelect, fiscaliaSelect.value, { includeAll: true }));
        }

        const render = () => {
            const renderers = {
                carpetas: renderCarpetas,
                prestadas: renderPrestadas,
                devueltas: renderDevueltas,
                desarchivadas: renderDesarchivadas,
            };
            body.innerHTML = rows.length ? rows.map(renderers[type]).join('') : App.emptyRow(body.closest('table').querySelectorAll('thead th').length);
        };

        const load = async () => {
            const query = App.queryFromForm(form);
            rows = await App.api(`/reportes/${type}${query ? `?${query}` : ''}`);
            render();
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            await load();
        });

        document.querySelectorAll('[data-export]').forEach((button) => {
            button.addEventListener('click', () => {
                const action = button.dataset.export;
                if (action === 'excel') exportExcel(type);
                if (action === 'pdf' || action === 'print') window.print();
            });
        });

        await load();
    }

    function renderCarpetas(item) {
        return `
            <tr>
                <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                <td>${App.escape(item.imputado)}</td>
                <td>${App.escape(item.agraviado)}</td>
                <td>${App.escape(item.delito)}</td>
                <td>${App.escape(item.fiscalia_codigo)}</td>
                <td>${App.escape(item.despacho_codigo)}</td>
                <td>${App.stateBadge(item.estado_archivo)}</td>
                <td>${App.formatDate(item.fecha_registro)}</td>
            </tr>
        `;
    }

    function renderPrestadas(item) {
        return `
            <tr>
                <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                <td>${App.escape(item.solicitante)}</td>
                <td>${App.escape(item.fiscalia_solicitante_codigo)} - ${App.escape(item.fiscalia_solicitante_nombre)}</td>
                <td>${App.formatDate(item.fecha_prestamo)}</td>
                <td>${Number(item.dias_transcurridos)}</td>
                <td>${App.alertBadge(item.alerta_color)}</td>
                <td>${App.escape(item.motivo_prestamo)}</td>
            </tr>
        `;
    }

    function renderDevueltas(item) {
        return `
            <tr>
                <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                <td>${App.escape(item.solicitante)}</td>
                <td>${App.formatDate(item.fecha_prestamo)}</td>
                <td>${App.formatDate(item.fecha_devolucion)}</td>
                <td>${App.escape(item.observacion_devolucion || '')}</td>
                <td>${App.stateBadge(item.estado_prestamo)}</td>
            </tr>
        `;
    }

    function renderDesarchivadas(item) {
        return `
            <tr>
                <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                <td>${App.escape(item.solicitante)}</td>
                <td>${App.formatDate(item.fecha_desarchivamiento)}</td>
                <td>${App.escape(item.motivo)}</td>
                <td>${App.escape(item.observacion || '')}</td>
                <td>${App.stateBadge(item.estado_archivo)}</td>
            </tr>
        `;
    }

    function exportExcel(type) {
        const table = document.querySelector('.report-table');
        const html = `
            <html>
            <head><meta charset="utf-8"></head>
            <body>${table.outerHTML}</body>
            </html>
        `;
        const blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `reporte-${type}.xls`;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    }
})();
