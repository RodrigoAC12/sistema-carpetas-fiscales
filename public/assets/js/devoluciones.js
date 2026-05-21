(function () {
    document.addEventListener('DOMContentLoaded', () => {
        if (document.body.dataset.page === 'devolver') {
            initDevoluciones();
        }
    });

    async function initDevoluciones() {
        const form = document.getElementById('devolucionForm');
        const select = document.getElementById('devolucionPrestamo');
        const body = document.getElementById('devolucionesPrestamosBody');
        let rows = [];

        document.getElementById('devolucionFecha').value = App.today();

        const render = () => {
            select.innerHTML = '<option value="">Seleccione</option>';
            rows.forEach((item) => {
                select.insertAdjacentHTML('beforeend', `<option value="${item.id}">${App.escape(item.numero_carpeta_fiscal)} - ${App.escape(item.solicitante)}</option>`);
            });

            body.innerHTML = rows.length ? rows.map((item) => `
                <tr>
                    <td><strong>${App.escape(item.numero_carpeta_fiscal)}</strong></td>
                    <td>${App.escape(item.solicitante)}</td>
                    <td>${Number(item.dias_transcurridos)}</td>
                    <td>${App.alertBadge(item.alerta_color)}</td>
                </tr>
            `).join('') : App.emptyRow(4);
        };

        const load = async () => {
            rows = await App.api('/prestamos/activos');
            render();
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                await App.api('/devoluciones', { method: 'POST', data: App.formData(form) });
                App.toast('Devolucion registrada correctamente');
                form.reset();
                document.getElementById('devolucionFecha').value = App.today();
                await load();
            } catch (error) {
                App.toast(error.message, 'Validacion');
            }
        });

        await load();
    }
})();
