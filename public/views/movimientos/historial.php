<?php
$pageTitle = 'Historial de movimientos';
$active = 'historial';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Busqueda de trazabilidad</h2>
            <p>Movimientos por carpeta fiscal</p>
        </div>
    </div>
    <form id="historialSearchForm" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label" for="historialNumero">Numero de carpeta</label>
            <input class="form-control" id="historialNumero" placeholder="12-2026">
        </div>
        <div class="col-12 col-md-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> Buscar</button>
        </div>
    </form>
</section>

<section class="panel mt-3">
    <div class="panel-header">
        <div>
            <h2 id="historialTitulo">Movimientos</h2>
            <p>Registro no eliminable</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle data-table">
            <thead>
            <tr>
                <th>Fecha</th>
                <th>Carpeta</th>
                <th>Tipo</th>
                <th>Estado anterior</th>
                <th>Estado nuevo</th>
                <th>Descripcion</th>
                <th>Responsable</th>
            </tr>
            </thead>
            <tbody id="historialBody"></tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
