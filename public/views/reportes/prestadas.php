<?php
$pageTitle = 'Reporte de carpetas prestadas';
$active = 'reporte-prestadas';
$reportType = 'prestadas';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel report-panel" data-report-type="<?= htmlspecialchars($reportType) ?>">
    <div class="panel-header">
        <div>
            <h2>Filtros del reporte</h2>
            <p>Prestamos activos</p>
        </div>
        <div class="report-actions">
            <button class="btn btn-light btn-sm" data-export="excel"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</button>
            <button class="btn btn-light btn-sm" data-export="pdf"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            <button class="btn btn-primary btn-sm" data-export="print"><i class="bi bi-printer"></i> Imprimir</button>
        </div>
    </div>
    <form class="row g-2 align-items-end report-filter-form">
        <div class="col-12 col-md-2"><label class="form-label">Numero</label><input class="form-control" name="numero"></div>
        <div class="col-12 col-md-3"><label class="form-label">Solicitante</label><input class="form-control" name="solicitante"></div>
        <div class="col-12 col-md-2"><label class="form-label">Desde</label><input class="form-control" name="fecha_desde" type="date"></div>
        <div class="col-12 col-md-2"><label class="form-label">Hasta</label><input class="form-control" name="fecha_hasta" type="date"></div>
        <div class="col-12 col-md-3"><button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> Filtrar</button></div>
    </form>
</section>

<section class="panel mt-3">
    <div class="table-responsive">
        <table class="table align-middle data-table report-table">
            <thead>
            <tr>
                <th>Carpeta</th>
                <th>Solicitante</th>
                <th>Fiscalia solicitante</th>
                <th>Fecha prestamo</th>
                <th>Dias</th>
                <th>Alerta</th>
                <th>Motivo</th>
            </tr>
            </thead>
            <tbody id="reportBody"></tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
