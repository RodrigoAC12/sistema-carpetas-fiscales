<?php
$pageTitle = 'Prestamos activos';
$active = 'prestamos-activos';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Carpetas prestadas</h2>
            <p>Control de plazos y alertas</p>
        </div>
        <button class="btn btn-primary btn-sm" id="btnRefreshPrestamos"><i class="bi bi-arrow-clockwise"></i> Actualizar</button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle data-table">
            <thead>
            <tr>
                <th>Carpeta</th>
                <th>Solicitante</th>
                <th>Fiscalia</th>
                <th>Fecha</th>
                <th>Dias</th>
                <th>Alerta</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody id="prestamosActivosBody"></tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
