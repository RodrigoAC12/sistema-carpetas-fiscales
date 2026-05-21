(function () {
    const API_BASE = window.API_BASE || '/sistema-carpetas-fiscales/api-gateway/index.php';

    const App = {
        async api(path, options = {}) {
            const config = {
                method: options.method || 'GET',
                headers: { 'Accept': 'application/json' },
            };

            if (options.data) {
                config.headers['Content-Type'] = 'application/json';
                config.body = JSON.stringify(options.data);
            }

            const response = await fetch(`${API_BASE}${path}`, config);
            const payload = await response.json().catch(() => ({
                success: false,
                message: 'Respuesta no valida del servidor',
                data: null,
            }));

            if (!payload.success) {
                throw new Error(payload.message || 'No se pudo completar la operacion');
            }

            return payload.data;
        },

        formData(form) {
            return Object.fromEntries(new FormData(form).entries());
        },

        queryFromForm(form) {
            const params = new URLSearchParams();
            new FormData(form).forEach((value, key) => {
                if (String(value).trim() !== '') {
                    params.append(key, value);
                }
            });
            return params.toString();
        },

        escape(value) {
            return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));
        },

        toast(message, title = 'Sistema') {
            const toastEl = document.getElementById('appToast');
            if (!toastEl || !window.bootstrap) {
                alert(message);
                return;
            }
            document.getElementById('toastTitle').textContent = title;
            document.getElementById('toastBody').textContent = message;
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3200 }).show();
        },

        emptyRow(colspan, text = 'No hay datos para mostrar') {
            return `<tr><td colspan="${colspan}" class="empty-row">${text}</td></tr>`;
        },

        formatDate(value) {
            if (!value) return '';
            return String(value).slice(0, 10);
        },

        today() {
            return new Date().toISOString().slice(0, 10);
        },

        stateBadge(state) {
            const value = String(state || '').toUpperCase();
            const label = value.replaceAll('_', ' ');
            const className = {
                ARCHIVO_CENTRAL: 'state-archivo-central',
                PRESTADA: 'state-prestada',
                DESARCHIVADA: 'state-desarchivada',
                ACTIVO: 'state-activo',
                DEVUELTO: 'state-devuelto',
                VENCIDO: 'state-vencido',
            }[value] || 'state-devuelto';
            return `<span class="badge-state ${className}">${label}</span>`;
        },

        alertBadge(color) {
            const value = String(color || '').toUpperCase();
            const className = {
                VERDE: 'alert-verde-badge',
                AMARILLO: 'alert-amarillo-badge',
                NARANJA: 'alert-naranja-badge',
                ROJO: 'alert-rojo-badge',
            }[value] || 'alert-verde-badge';
            return `<span class="badge-alert ${className}">${value}</span>`;
        },

        async loadFiscalias(select, options = {}) {
            if (!select) return [];
            const fiscalias = await App.api('/catalogo/fiscalias');
            const activeOnly = options.activeOnly !== false;
            const rows = activeOnly ? fiscalias.filter((item) => Number(item.estado) === 1) : fiscalias;
            select.innerHTML = options.includeAll ? '<option value="">Todas</option>' : '<option value="">Seleccione</option>';
            rows.forEach((fiscalia) => {
                select.insertAdjacentHTML('beforeend', `<option value="${fiscalia.id}">${App.escape(fiscalia.codigo)} - ${App.escape(fiscalia.nombre)}</option>`);
            });
            return rows;
        },

        async loadDespachos(select, fiscaliaId, options = {}) {
            if (!select) return [];
            select.innerHTML = options.includeAll ? '<option value="">Todos</option>' : '<option value="">Seleccione</option>';
            if (!fiscaliaId) return [];
            const despachos = await App.api(`/catalogo/fiscalias/${fiscaliaId}/despachos`);
            const activeOnly = options.activeOnly !== false;
            const rows = activeOnly ? despachos.filter((item) => Number(item.estado) === 1) : despachos;
            rows.forEach((despacho) => {
                select.insertAdjacentHTML('beforeend', `<option value="${despacho.id}">${App.escape(despacho.codigo)} - ${App.escape(despacho.nombre)}</option>`);
            });
            return rows;
        },

        recordPreview(carpeta) {
            if (!carpeta) return '';
            return `
                <h3>${App.escape(carpeta.numero_carpeta_fiscal)} ${App.stateBadge(carpeta.estado_archivo)}</h3>
                <p><strong>Imputado:</strong> ${App.escape(carpeta.imputado)}</p>
                <p><strong>Agraviado:</strong> ${App.escape(carpeta.agraviado)}</p>
                <p><strong>Fiscalia:</strong> ${App.escape(carpeta.fiscalia_codigo || '')} / ${App.escape(carpeta.despacho_codigo || '')}</p>
            `;
        },
    };

    window.App = App;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });

        const page = document.body.dataset.page;
        if (page === 'fiscalias') initFiscalias();
        if (page === 'despachos') initDespachos();
        if (page === 'registrar-carpeta') initRegistrarCarpeta();
        if (page === 'consultar-carpetas') initConsultarCarpetas();
        if (page === 'historial') initHistorial();
        if (page === 'desarchivar') initDesarchivar();
    });

    async function initFiscalias() {
        const form = document.getElementById('fiscaliaForm');
        const body = document.getElementById('fiscaliasTableBody');
        const reset = document.getElementById('btnResetFiscalia');
        let fiscalias = [];

        const clearForm = () => {
            form.reset();
            document.getElementById('fiscaliaId').value = '';
        };

        const render = () => {
            body.innerHTML = fiscalias.length ? fiscalias.map((item) => `
                <tr>
                    <td><strong>${App.escape(item.codigo)}</strong></td>
                    <td>${App.escape(item.nombre)}</td>
                    <td>${Number(item.estado) === 1 ? App.stateBadge('ACTIVO') : App.stateBadge('VENCIDO')}</td>
                    <td>${App.formatDate(item.fecha_registro)}</td>
                    <td class="text-end">
                        <span class="table-actions">
                            <button class="btn btn-light" title="Editar" data-action="edit" data-id="${item.id}"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-light" title="Cambiar estado" data-action="toggle" data-id="${item.id}"><i class="bi bi-power"></i></button>
                        </span>
                    </td>
                </tr>
            `).join('') : App.emptyRow(5);
        };

        const load = async () => {
            fiscalias = await App.api('/catalogo/fiscalias');
            render();
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const data = App.formData(form);
            const id = data.id;
            delete data.id;
            try {
                if (id) {
                    await App.api(`/catalogo/fiscalias/${id}`, { method: 'PUT', data });
                    App.toast('Fiscalia actualizada correctamente');
                } else {
                    await App.api('/catalogo/fiscalias', { method: 'POST', data });
                    App.toast('Fiscalia registrada correctamente');
                }
                clearForm();
                await load();
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        reset.addEventListener('click', clearForm);

        body.addEventListener('click', async (event) => {
            const button = event.target.closest('button[data-action]');
            if (!button) return;
            const item = fiscalias.find((row) => String(row.id) === button.dataset.id);
            if (!item) return;

            if (button.dataset.action === 'edit') {
                document.getElementById('fiscaliaId').value = item.id;
                document.getElementById('fiscaliaCodigo').value = item.codigo;
                document.getElementById('fiscaliaNombre').value = item.nombre;
            }

            if (button.dataset.action === 'toggle') {
                await App.api(`/catalogo/fiscalias/${item.id}`, {
                    method: 'PATCH',
                    data: { estado: Number(item.estado) === 1 ? 0 : 1 },
                });
                App.toast('Estado actualizado correctamente');
                await load();
            }
        });

        await load();
    }

    async function initDespachos() {
        const form = document.getElementById('despachoForm');
        const body = document.getElementById('despachosTableBody');
        const fiscaliaSelect = document.getElementById('despachoFiscalia');
        const filterSelect = document.getElementById('filterDespachoFiscalia');
        let despachos = [];

        const clearForm = () => {
            form.reset();
            document.getElementById('despachoId').value = '';
        };

        const render = () => {
            body.innerHTML = despachos.length ? despachos.map((item) => `
                <tr>
                    <td>${App.escape(item.fiscalia_codigo)} - ${App.escape(item.fiscalia_nombre)}</td>
                    <td><strong>${App.escape(item.codigo)}</strong></td>
                    <td>${App.escape(item.nombre)}</td>
                    <td>${Number(item.estado) === 1 ? App.stateBadge('ACTIVO') : App.stateBadge('VENCIDO')}</td>
                    <td class="text-end">
                        <span class="table-actions">
                            <button class="btn btn-light" title="Editar" data-action="edit" data-id="${item.id}"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-light" title="Cambiar estado" data-action="toggle" data-id="${item.id}"><i class="bi bi-power"></i></button>
                        </span>
                    </td>
                </tr>
            `).join('') : App.emptyRow(5);
        };

        const load = async () => {
            const query = filterSelect.value ? `?fiscalia_id=${filterSelect.value}` : '';
            despachos = await App.api(`/catalogo/despachos${query}`);
            render();
        };

        await App.loadFiscalias(fiscaliaSelect);
        await App.loadFiscalias(filterSelect, { includeAll: true });
        await load();

        filterSelect.addEventListener('change', load);
        document.getElementById('btnResetDespacho').addEventListener('click', clearForm);

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const data = App.formData(form);
            const id = data.id;
            delete data.id;
            try {
                if (id) {
                    await App.api(`/catalogo/despachos/${id}`, { method: 'PUT', data });
                    App.toast('Despacho actualizado correctamente');
                } else {
                    await App.api('/catalogo/despachos', { method: 'POST', data });
                    App.toast('Despacho registrado correctamente');
                }
                clearForm();
                await load();
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        body.addEventListener('click', async (event) => {
            const button = event.target.closest('button[data-action]');
            if (!button) return;
            const item = despachos.find((row) => String(row.id) === button.dataset.id);
            if (!item) return;

            if (button.dataset.action === 'edit') {
                document.getElementById('despachoId').value = item.id;
                fiscaliaSelect.value = item.fiscalia_id;
                document.getElementById('despachoCodigo').value = item.codigo;
                document.getElementById('despachoNombre').value = item.nombre;
            }

            if (button.dataset.action === 'toggle') {
                await App.api(`/catalogo/despachos/${item.id}`, {
                    method: 'PATCH',
                    data: { estado: Number(item.estado) === 1 ? 0 : 1 },
                });
                App.toast('Estado actualizado correctamente');
                await load();
            }
        });
    }

    async function initRegistrarCarpeta() {
        const form = document.getElementById('carpetaForm');
        const fiscaliaSelect = document.getElementById('carpetaFiscalia');
        const despachoSelect = document.getElementById('carpetaDespacho');

        await App.loadFiscalias(fiscaliaSelect);
        fiscaliaSelect.addEventListener('change', () => App.loadDespachos(despachoSelect, fiscaliaSelect.value));

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await App.api('/carpetas', { method: 'POST', data: App.formData(form) });
                App.toast('Carpeta registrada en Archivo Central');
                form.reset();
                despachoSelect.innerHTML = '<option value="">Seleccione</option>';
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });
    }

    async function initConsultarCarpetas() {
        const form = document.getElementById('carpetasFilterForm');
        const body = document.getElementById('carpetasTableBody');
        const fiscaliaSelect = document.getElementById('filterFiscalia');
        const despachoSelect = document.getElementById('filterDespacho');
        let carpetas = [];

        await App.loadFiscalias(fiscaliaSelect, { includeAll: true });
        fiscaliaSelect.addEventListener('change', () => App.loadDespachos(despachoSelect, fiscaliaSelect.value, { includeAll: true }));

        const render = () => {
            body.innerHTML = carpetas.length ? carpetas.map((item) => {
                const disponible = item.estado_archivo === 'ARCHIVO_CENTRAL';
                const numero = encodeURIComponent(item.numero_carpeta_fiscal);
                return `
                    <tr>
                        <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                        <td>${App.escape(item.imputado)}</td>
                        <td>${App.escape(item.agraviado)}</td>
                        <td>${App.escape(item.fiscalia_codigo)}</td>
                        <td>${App.escape(item.despacho_codigo)}</td>
                        <td>${App.stateBadge(item.estado_archivo)}</td>
                        <td class="text-end">
                            <span class="table-actions">
                                <button class="btn btn-light" title="Historial" data-action="history" data-id="${item.id}"><i class="bi bi-clock-history"></i></button>
                                <a class="btn btn-light ${disponible ? '' : 'disabled'}" title="Prestar" href="${window.PUBLIC_URL}/views/prestamos/registrar.php?numero=${numero}"><i class="bi bi-box-arrow-up-right"></i></a>
                                <a class="btn btn-light ${disponible ? '' : 'disabled'}" title="Desarchivar" href="${window.PUBLIC_URL}/views/desarchivamientos/registrar.php?numero=${numero}"><i class="bi bi-folder-symlink"></i></a>
                            </span>
                        </td>
                    </tr>
                `;
            }).join('') : App.emptyRow(7);
        };

        const load = async () => {
            const query = App.queryFromForm(form);
            carpetas = await App.api(`/carpetas${query ? `?${query}` : ''}`);
            render();
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            await load();
        });

        document.getElementById('btnClearCarpetasFilters').addEventListener('click', async () => {
            form.reset();
            despachoSelect.innerHTML = '<option value="">Todos</option>';
            await load();
        });

        body.addEventListener('click', async (event) => {
            const button = event.target.closest('button[data-action="history"]');
            if (!button) return;
            const movements = await App.api(`/movimientos/carpeta/${button.dataset.id}`);
            const modalBody = document.getElementById('historialModalBody');
            modalBody.innerHTML = movements.length ? movements.map((item) => `
                <tr>
                    <td>${App.escape(item.fecha_movimiento)}</td>
                    <td>${App.stateBadge(item.tipo_movimiento)}</td>
                    <td>${App.escape(item.estado_anterior || '')}</td>
                    <td>${App.escape(item.estado_nuevo)}</td>
                    <td>${App.escape(item.descripcion)}</td>
                    <td>${App.escape(item.usuario_responsable)}</td>
                </tr>
            `).join('') : App.emptyRow(6);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('historialModal')).show();
        });

        await load();
    }

    async function initHistorial() {
        const form = document.getElementById('historialSearchForm');
        const body = document.getElementById('historialBody');
        const title = document.getElementById('historialTitulo');

        const render = (rows) => {
            body.innerHTML = rows.length ? rows.map((item) => `
                <tr>
                    <td>${App.escape(item.fecha_movimiento)}</td>
                    <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                    <td>${App.stateBadge(item.tipo_movimiento)}</td>
                    <td>${App.escape(item.estado_anterior || '')}</td>
                    <td>${App.escape(item.estado_nuevo)}</td>
                    <td>${App.escape(item.descripcion)}</td>
                    <td>${App.escape(item.usuario_responsable)}</td>
                </tr>
            `).join('') : App.emptyRow(7);
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const numero = document.getElementById('historialNumero').value.trim();
            try {
                if (!numero) {
                    const rows = await App.api('/movimientos');
                    title.textContent = 'Movimientos';
                    render(rows);
                    return;
                }
                const carpeta = await App.api(`/carpetas/numero/${encodeURIComponent(numero)}`);
                const rows = await App.api(`/movimientos/carpeta/${carpeta.id}`);
                title.textContent = `Movimientos de ${carpeta.numero_carpeta_fiscal}`;
                render(rows);
            } catch (error) {
                App.toast(error.message, 'Busqueda');
            }
        });

        render(await App.api('/movimientos'));
    }

    async function initDesarchivar() {
        const searchForm = document.getElementById('buscarCarpetaDesarchivarForm');
        const form = document.getElementById('desarchivarForm');
        const preview = document.getElementById('desarchivarCarpetaInfo');
        const carpetaInput = document.getElementById('desarchivarCarpetaId');
        const dateInput = document.getElementById('fechaDesarchivamiento');
        const submitButton = form.querySelector('button[type="submit"]');

        dateInput.value = App.today();
        submitButton.disabled = true;

        const loadCarpeta = async (numero) => {
            const carpeta = await App.api(`/carpetas/numero/${encodeURIComponent(numero)}`);
            const availability = await App.api(`/carpetas/${carpeta.id}/disponibilidad-desarchivamiento`);
            carpetaInput.value = carpeta.id;
            preview.innerHTML = `${App.recordPreview(carpeta)}<p><strong>Validacion:</strong> ${App.escape(availability.mensaje)}</p>`;
            submitButton.disabled = !availability.disponible;
        };

        searchForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await loadCarpeta(document.getElementById('desarchivarNumeroBusqueda').value.trim());
            } catch (error) {
                carpetaInput.value = '';
                submitButton.disabled = true;
                preview.innerHTML = '';
                App.toast(error.message, 'Busqueda');
            }
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await App.api('/desarchivamientos', { method: 'POST', data: App.formData(form) });
                App.toast('Desarchivamiento registrado correctamente');
                form.reset();
                dateInput.value = App.today();
                carpetaInput.value = '';
                preview.innerHTML = '';
                submitButton.disabled = true;
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        const params = new URLSearchParams(location.search);
        if (params.get('numero')) {
            document.getElementById('desarchivarNumeroBusqueda').value = params.get('numero');
            await loadCarpeta(params.get('numero')).catch((error) => App.toast(error.message, 'Busqueda'));
        }
    }
})();
