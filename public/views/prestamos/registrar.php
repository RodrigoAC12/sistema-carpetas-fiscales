<?php
$pageTitle = 'Registro de prestamo';
$active = 'prestamo-registrar';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-4">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Buscar carpeta</h2>
                    <p>Validacion de disponibilidad</p>
                </div>
            </div>
            <form id="buscarCarpetaPrestamoForm" class="input-group">
                <input class="form-control" id="prestamoNumeroBusqueda" placeholder="Numero de carpeta">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <div id="prestamoCarpetaInfo" class="record-preview mt-3"></div>
        </section>
    </div>
    <div class="col-12 col-xl-8">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Datos del prestamo</h2>
                    <p>Solicitud de carpeta fiscal</p>
                </div>
            </div>
            <form id="prestamoForm" class="row g-3">
                <input type="hidden" id="prestamoCarpetaId" name="carpeta_id">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="prestamoFiscalia">Fiscalia solicitante</label>
                    <select class="form-select" id="prestamoFiscalia" name="fiscalia_solicitante_id" required></select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="prestamoSolicitante">Solicitante</label>
                    <input class="form-control" id="prestamoSolicitante" name="solicitante" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="prestamoFecha">Fecha de prestamo</label>
                    <input class="form-control" id="prestamoFecha" name="fecha_prestamo" type="date" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="prestamoMotivo">Motivo de prestamo</label>
                    <textarea class="form-control" id="prestamoMotivo" name="motivo_prestamo" rows="4" required></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Confirmar prestamo</button>
                </div>
            </form>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
