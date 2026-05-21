<?php
$pageTitle = 'Devolucion de carpeta';
$active = 'devolver';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-5">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Prestamo activo</h2>
                    <p>Seleccion de carpeta prestada</p>
                </div>
            </div>
            <form id="devolucionForm" class="form-grid">
                <div>
                    <label class="form-label" for="devolucionPrestamo">Carpeta prestada</label>
                    <select class="form-select" id="devolucionPrestamo" name="prestamo_id" required></select>
                </div>
                <div>
                    <label class="form-label" for="devolucionFecha">Fecha de devolucion</label>
                    <input class="form-control" id="devolucionFecha" name="fecha_devolucion" type="date" required>
                </div>
                <div>
                    <label class="form-label" for="devolucionObservacion">Observacion</label>
                    <textarea class="form-control" id="devolucionObservacion" name="observacion_devolucion" rows="4"></textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="bi bi-box-arrow-in-down-left"></i> Confirmar devolucion</button>
            </form>
        </section>
    </div>
    <div class="col-12 col-xl-7">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Prestamos disponibles para devolucion</h2>
                    <p>Estado ACTIVO</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle data-table">
                    <thead>
                    <tr>
                        <th>Carpeta</th>
                        <th>Solicitante</th>
                        <th>Dias</th>
                        <th>Alerta</th>
                    </tr>
                    </thead>
                    <tbody id="devolucionesPrestamosBody"></tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
