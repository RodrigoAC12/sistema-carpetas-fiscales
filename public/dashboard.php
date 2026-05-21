<?php
$pageTitle = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/layout/sidebar.php';
?>

<div class="row g-3 stat-grid">
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="stat-card accent-blue">
            <i class="bi bi-folder2-open"></i>
            <span>Total carpetas</span>
            <strong id="dashTotalCarpetas">0</strong>
        </article>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="stat-card accent-green">
            <i class="bi bi-archive"></i>
            <span>Archivo Central</span>
            <strong id="dashArchivoCentral">0</strong>
        </article>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="stat-card accent-yellow">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>Prestadas</span>
            <strong id="dashPrestadas">0</strong>
        </article>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="stat-card accent-gray">
            <i class="bi bi-folder-symlink"></i>
            <span>Desarchivadas</span>
            <strong id="dashDesarchivadas">0</strong>
        </article>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12 col-xl-5">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Alertas de prestamos</h2>
                    <p>Semaforo por dias transcurridos</p>
                </div>
                <button class="btn btn-sm btn-primary" id="btnSendReminders">
                    <i class="bi bi-envelope-paper"></i> Recordatorios
                </button>
            </div>
            <div class="alert-grid">
                <div class="alert-tile alert-verde"><span>Verde</span><strong id="dashAlertaVerde">0</strong></div>
                <div class="alert-tile alert-amarilla"><span>Amarilla</span><strong id="dashAlertaAmarilla">0</strong></div>
                <div class="alert-tile alert-naranja"><span>Naranja</span><strong id="dashAlertaNaranja">0</strong></div>
                <div class="alert-tile alert-roja"><span>Roja</span><strong id="dashAlertaRoja">0</strong></div>
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-7">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2>Accesos rapidos</h2>
                    <p>Operaciones frecuentes</p>
                </div>
            </div>
            <div class="quick-actions">
                <a class="quick-action" href="<?= htmlspecialchars($publicUrl) ?>/views/carpetas/registrar.php"><i class="bi bi-folder-plus"></i><span>Registrar carpeta</span></a>
                <a class="quick-action" href="<?= htmlspecialchars($publicUrl) ?>/views/prestamos/registrar.php"><i class="bi bi-box-arrow-up-right"></i><span>Prestar carpeta</span></a>
                <a class="quick-action" href="<?= htmlspecialchars($publicUrl) ?>/views/devoluciones/devolver.php"><i class="bi bi-box-arrow-in-down-left"></i><span>Registrar devolucion</span></a>
                <a class="quick-action" href="<?= htmlspecialchars($publicUrl) ?>/views/reportes/carpetas.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Reportes</span></a>
            </div>
        </section>
    </div>
</div>

<section class="panel mt-3">
    <div class="panel-header">
        <div>
            <h2>Ultimos movimientos</h2>
            <p>Trazabilidad reciente</p>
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
                <th>Responsable</th>
            </tr>
            </thead>
            <tbody id="dashMovementsBody"></tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/views/layout/footer.php'; ?>
