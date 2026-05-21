<?php
$pageTitle = 'Registro de carpetas';
$active = 'registrar-carpeta';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Datos de carpeta fiscal</h2>
            <p>Ingreso al Archivo Central</p>
        </div>
    </div>
    <form id="carpetaForm" class="row g-3">
        <div class="col-12 col-md-4">
            <label class="form-label" for="numeroCarpeta">Numero de carpeta fiscal</label>
            <input class="form-control" id="numeroCarpeta" name="numero_carpeta_fiscal" required placeholder="12-2026">
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="imputado">Imputado</label>
            <input class="form-control" id="imputado" name="imputado" required>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="agraviado">Agraviado</label>
            <input class="form-control" id="agraviado" name="agraviado" required>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="delito">Delito</label>
            <input class="form-control" id="delito" name="delito" required>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="carpetaFiscalia">Fiscalia</label>
            <select class="form-select" id="carpetaFiscalia" name="fiscalia_id" required></select>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="carpetaDespacho">Despacho</label>
            <select class="form-select" id="carpetaDespacho" name="despacho_id" required></select>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label" for="fiscalResponsable">Fiscal responsable</label>
            <input class="form-control" id="fiscalResponsable" name="fiscal_responsable" required>
        </div>
        <div class="col-12 col-md-2">
            <label class="form-label" for="folios">Folios</label>
            <input class="form-control" id="folios" name="folios" type="number" min="0" value="0" required>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label" for="estadoDocumental">Estado documental</label>
            <input class="form-control" id="estadoDocumental" name="estado_documental" required placeholder="Archivo consentido">
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label" for="correoElectronico">Correo electronico</label>
            <input class="form-control" id="correoElectronico" name="correo_electronico" type="email" required>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2">
            <button class="btn btn-light" type="reset"><i class="bi bi-eraser"></i> Limpiar</button>
            <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Registrar carpeta</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
