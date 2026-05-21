<?php
$pageTitle = 'Desarchivamiento';
$active = 'desarchivar';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-4">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Buscar carpeta</h2>
                    <p>Validacion documental</p>
                </div>
            </div>
            <form id="buscarCarpetaDesarchivarForm" class="input-group">
                <input class="form-control" id="desarchivarNumeroBusqueda" placeholder="Numero de carpeta">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <div id="desarchivarCarpetaInfo" class="record-preview mt-3"></div>
        </section>
    </div>
    <div class="col-12 col-xl-8">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Datos de desarchivamiento</h2>
                    <p>Solicitud de salida definitiva</p>
                </div>
            </div>
            <form id="desarchivarForm" class="row g-3">
                <input type="hidden" id="desarchivarCarpetaId" name="carpeta_id">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="fechaDesarchivamiento">Fecha</label>
                    <input class="form-control" id="fechaDesarchivamiento" name="fecha_desarchivamiento" type="date" required>
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label" for="desarchivarSolicitante">Solicitante</label>
                    <input class="form-control" id="desarchivarSolicitante" name="solicitante" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="desarchivarMotivo">Motivo</label>
                    <textarea class="form-control" id="desarchivarMotivo" name="motivo" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="desarchivarObservacion">Observacion</label>
                    <textarea class="form-control" id="desarchivarObservacion" name="observacion" rows="3"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-folder-symlink"></i> Confirmar desarchivamiento</button>
                </div>
            </form>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
