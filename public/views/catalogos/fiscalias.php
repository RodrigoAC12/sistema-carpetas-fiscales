<?php
$pageTitle = 'Gestion de fiscalias';
$active = 'fiscalias';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-4">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Nueva fiscalia</h2>
                    <p>Catalogo institucional</p>
                </div>
            </div>
            <form id="fiscaliaForm" class="form-grid">
                <input type="hidden" name="id" id="fiscaliaId">
                <div>
                    <label class="form-label" for="fiscaliaCodigo">Codigo</label>
                    <input class="form-control" id="fiscaliaCodigo" name="codigo" required maxlength="30" placeholder="4FPPC-HYO">
                </div>
                <div>
                    <label class="form-label" for="fiscaliaNombre">Nombre</label>
                    <input class="form-control" id="fiscaliaNombre" name="nombre" required maxlength="160" placeholder="Fiscalia Provincial Penal">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Guardar</button>
                    <button class="btn btn-light" type="button" id="btnResetFiscalia"><i class="bi bi-x-circle"></i> Limpiar</button>
                </div>
            </form>
        </section>
    </div>
    <div class="col-12 col-xl-8">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Fiscalias registradas</h2>
                    <p>Activacion y edicion</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle data-table">
                    <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Registro</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody id="fiscaliasTableBody"></tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
