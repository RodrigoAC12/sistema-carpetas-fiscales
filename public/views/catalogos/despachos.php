<?php
$pageTitle = 'Gestion de despachos';
$active = 'despachos';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-4">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Nuevo despacho</h2>
                    <p>Asociado a fiscalia</p>
                </div>
            </div>
            <form id="despachoForm" class="form-grid">
                <input type="hidden" name="id" id="despachoId">
                <div>
                    <label class="form-label" for="despachoFiscalia">Fiscalia</label>
                    <select class="form-select" id="despachoFiscalia" name="fiscalia_id" required></select>
                </div>
                <div>
                    <label class="form-label" for="despachoCodigo">Codigo</label>
                    <input class="form-control" id="despachoCodigo" name="codigo" required maxlength="30" placeholder="3D">
                </div>
                <div>
                    <label class="form-label" for="despachoNombre">Nombre</label>
                    <input class="form-control" id="despachoNombre" name="nombre" required maxlength="160" placeholder="Tercer Despacho">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Guardar</button>
                    <button class="btn btn-light" type="button" id="btnResetDespacho"><i class="bi bi-x-circle"></i> Limpiar</button>
                </div>
            </form>
        </section>
    </div>
    <div class="col-12 col-xl-8">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Despachos registrados</h2>
                    <p>Filtro por fiscalia</p>
                </div>
                <select class="form-select form-select-sm panel-filter" id="filterDespachoFiscalia"></select>
            </div>
            <div class="table-responsive">
                <table class="table align-middle data-table">
                    <thead>
                    <tr>
                        <th>Fiscalia</th>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody id="despachosTableBody"></tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
