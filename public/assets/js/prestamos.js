(function () {
    document.addEventListener('DOMContentLoaded', () => {
        const page = document.body.dataset.page;
        if (page === 'prestamo-registrar') initRegistrarPrestamo();
        if (page === 'prestamos-activos') initPrestamosActivos();
    });

    async function initRegistrarPrestamo() {
        const searchForm = document.getElementById('buscarCarpetaPrestamoForm');
        const form = document.getElementById('prestamoForm');
        const preview = document.getElementById('prestamoCarpetaInfo');
        const carpetaInput = document.getElementById('prestamoCarpetaId');
        const submitButton = form.querySelector('button[type="submit"]');
        const fiscaliaSelect = document.getElementById('prestamoFiscalia');

        document.getElementById('prestamoFecha').value = App.today();
        submitButton.disabled = true;
        await App.loadFiscalias(fiscaliaSelect);

        const loadCarpeta = async (numero) => {
            const carpeta = await App.api(`/carpetas/numero/${encodeURIComponent(numero)}`);
            const availability = await App.api(`/carpetas/${carpeta.id}/disponibilidad-prestamo`);
            carpetaInput.value = carpeta.id;
            preview.innerHTML = `${App.recordPreview(carpeta)}<p><strong>Validacion:</strong> ${App.escape(availability.mensaje)}</p>`;
            submitButton.disabled = !availability.disponible;
        };

        searchForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await loadCarpeta(document.getElementById('prestamoNumeroBusqueda').value.trim());
            } catch (error) {
                carpetaInput.value = '';
                preview.innerHTML = '';
                submitButton.disabled = true;
                App.toast(error.message, 'Busqueda');
            }
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await App.api('/prestamos', { method: 'POST', data: App.formData(form) });
                App.toast('Prestamo registrado correctamente');
                form.reset();
                document.getElementById('prestamoFecha').value = App.today();
                carpetaInput.value = '';
                preview.innerHTML = '';
                submitButton.disabled = true;
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        const params = new URLSearchParams(location.search);
        if (params.get('numero')) {
            document.getElementById('prestamoNumeroBusqueda').value = params.get('numero');
            await loadCarpeta(params.get('numero')).catch((error) => App.toast(error.message, 'Busqueda'));
        }
    }

    async function initPrestamosActivos() {
        const body = document.getElementById('prestamosActivosBody');
        const refresh = document.getElementById('btnRefreshPrestamos');
        let rows = [];

        const render = () => {
            body.innerHTML = rows.length ? rows.map((item) => `
                <tr>
                    <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                    <td>${App.escape(item.solicitante)}</td>
                    <td>${App.escape(item.fiscalia_solicitante_codigo)} - ${App.escape(item.fiscalia_solicitante_nombre)}</td>
                    <td>${App.formatDate(item.fecha_prestamo)}</td>
                    <td><strong>${Number(item.dias_transcurridos)}</strong></td>
                    <td>${App.alertBadge(item.alerta_color)}</td>
                    <td>${App.stateBadge(item.estado_prestamo)}</td>
                    <td class="text-end">
                        <span class="table-actions">
                            <button class="btn btn-light" title="Devolver" data-action="return" data-id="${item.id}"><i class="bi bi-box-arrow-in-down-left"></i></button>
                        </span>
                    </td>
                </tr>
            `).join('') : App.emptyRow(8);
        };

        const load = async () => {
            rows = await App.api('/prestamos/activos');
            render();
        };

        refresh.addEventListener('click', load);

        body.addEventListener('click', async (event) => {
            const button = event.target.closest('button[data-action="return"]');
            if (!button) return;
            if (!confirm('Confirmar devolucion de la carpeta seleccionada')) return;

            try {
                await App.api(`/prestamos/${button.dataset.id}/devolver`, {
                    method: 'POST',
                    data: {
                        fecha_devolucion: App.today(),
                        observacion_devolucion: 'Devuelto desde prestamos activos',
                    },
                });
                App.toast('Devolucion registrada correctamente');
                await load();
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        await load();
    }
})();
