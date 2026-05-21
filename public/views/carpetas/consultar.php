<?php
$pageTitle = 'Consulta de carpetas';
$active = 'consultar-carpetas';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Filtros</h2>
            <p>Busqueda documental</p>
        </div>
    </div>
    <form id="carpetasFilterForm" class="row g-2 align-items-end">
        <div class="col-12 col-md-2">
            <label class="form-label" for="filterNumero">Numero</label>
            <input class="form-control" id="filterNumero" name="numero">
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label" for="filterFiscalia">Fiscalia</label>
            <select class="form-select" id="filterFiscalia" name="fiscalia_id"></select>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label" for="filterDespacho">Despacho</label>
            <select class="form-select" id="filterDespacho" name="despacho_id"></select>
        </div>
        <div class="col-12 col-md-2">
            <label class="form-label" for="filterEstado">Estado</label>
            <select class="form-select" id="filterEstado" name="estado">
                <option value="">Todos</option>
                <option value="ARCHIVO_CENTRAL">Archivo Central</option>
                <option value="PRESTADA">Prestada</option>
                <option value="DESARCHIVADA">Desarchivada</option>
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i></button>
            <button class="btn btn-light" type="button" id="btnClearCarpetasFilters"><i class="bi bi-x-circle"></i></button>
        </div>
    </form>
</section>

<section class="panel mt-3">
    <div class="panel-header">
        <div>
            <h2>Carpetas registradas</h2>
            <p>Acciones segun estado</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle data-table">
            <thead>
            <tr>
                <th>Numero</th>
                <th>Imputado</th>
                <th>Agraviado</th>
                <th>Fiscalia</th>
                <th>Despacho</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody id="carpetasTableBody"></tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="historialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Historial de carpeta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table align-middle data-table">
                        <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Anterior</th>
                            <th>Nuevo</th>
                            <th>Descripcion</th>
                            <th>Responsable</th>
                        </tr>
                        </thead>
                        <tbody id="historialModalBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
