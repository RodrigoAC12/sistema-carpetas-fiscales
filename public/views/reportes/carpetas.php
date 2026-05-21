<?php
$pageTitle = 'Reporte de carpetas';
$active = 'reporte-carpetas';
$reportType = 'carpetas';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel report-panel" data-report-type="<?= htmlspecialchars($reportType) ?>">
    <div class="panel-header">
        <div>
            <h2>Filtros del reporte</h2>
            <p>Carpetas registradas</p>
        </div>
        <div class="report-actions">
            <button class="btn btn-light btn-sm" data-export="excel"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</button>
            <button class="btn btn-light btn-sm" data-export="pdf"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            <button class="btn btn-primary btn-sm" data-export="print"><i class="bi bi-printer"></i> Imprimir</button>
        </div>
    </div>
    <form class="row g-2 align-items-end report-filter-form">
        <div class="col-12 col-md-2">
            <label class="form-label">Numero</label>
            <input class="form-control" name="numero">
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label">Fiscalia</label>
            <select class="form-select report-fiscalia" name="fiscalia_id"></select>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label">Despacho</label>
            <select class="form-select report-despacho" name="despacho_id"></select>
        </div>
        <div class="col-12 col-md-2">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado">
                <option value="">Todos</option>
                <option value="ARCHIVO_CENTRAL">Archivo Central</option>
                <option value="PRESTADA">Prestada</option>
                <option value="DESARCHIVADA">Desarchivada</option>
            </select>
        </div>
        <div class="col-12 col-md-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
</section>

<section class="panel mt-3">
    <div class="table-responsive">
        <table class="table align-middle data-table report-table">
            <thead>
            <tr>
                <th>Numero</th>
                <th>Imputado</th>
                <th>Agraviado</th>
                <th>Delito</th>
                <th>Fiscalia</th>
                <th>Despacho</th>
                <th>Estado</th>
                <th>Registro</th>
            </tr>
            </thead>
            <tbody id="reportBody"></tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
