<?php
declare(strict_types=1);
?>
<aside class="sidebar">
    <a class="brand" href="<?= htmlspecialchars($publicUrl) ?>/dashboard.php">
        <span class="brand-mark"><i class="bi bi-archive"></i></span>
        <span>
            <strong>Archivo Central</strong>
            <small>Carpetas fiscales</small>
        </span>
    </a>

    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/dashboard.php">
            <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
        </a>
        <div class="nav-section">Catalogos</div>
        <a class="nav-link <?= $active === 'fiscalias' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/catalogos/fiscalias.php">
            <i class="bi bi-building"></i><span>Fiscalias</span>
        </a>
        <a class="nav-link <?= $active === 'despachos' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/catalogos/despachos.php">
            <i class="bi bi-diagram-3"></i><span>Despachos</span>
        </a>
        <div class="nav-section">Carpetas</div>
        <a class="nav-link <?= $active === 'registrar-carpeta' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/carpetas/registrar.php">
            <i class="bi bi-folder-plus"></i><span>Registrar</span>
        </a>
        <a class="nav-link <?= $active === 'consultar-carpetas' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/carpetas/consultar.php">
            <i class="bi bi-search"></i><span>Consultar</span>
        </a>
        <div class="nav-section">Movimientos</div>
        <a class="nav-link <?= $active === 'prestamo-registrar' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/prestamos/registrar.php">
            <i class="bi bi-box-arrow-up-right"></i><span>Prestar</span>
        </a>
        <a class="nav-link <?= $active === 'prestamos-activos' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/prestamos/activos.php">
            <i class="bi bi-clock-history"></i><span>Prestamos activos</span>
        </a>
        <a class="nav-link <?= $active === 'devolver' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/devoluciones/devolver.php">
            <i class="bi bi-box-arrow-in-down-left"></i><span>Devoluciones</span>
        </a>
        <a class="nav-link <?= $active === 'desarchivar' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/desarchivamientos/registrar.php">
            <i class="bi bi-folder-symlink"></i><span>Desarchivar</span>
        </a>
        <a class="nav-link <?= $active === 'historial' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/movimientos/historial.php">
            <i class="bi bi-list-check"></i><span>Historial</span>
        </a>
        <div class="nav-section">Reportes</div>
        <a class="nav-link <?= $active === 'reporte-carpetas' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/reportes/carpetas.php">
            <i class="bi bi-file-earmark-text"></i><span>Carpetas</span>
        </a>
        <a class="nav-link <?= $active === 'reporte-prestadas' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/reportes/prestadas.php">
            <i class="bi bi-file-earmark-arrow-up"></i><span>Prestadas</span>
        </a>
        <a class="nav-link <?= $active === 'reporte-devueltas' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/reportes/devueltas.php">
            <i class="bi bi-file-earmark-arrow-down"></i><span>Devueltas</span>
        </a>
        <a class="nav-link <?= $active === 'reporte-desarchivadas' ? 'active' : '' ?>" href="<?= htmlspecialchars($publicUrl) ?>/views/reportes/desarchivadas.php">
            <i class="bi bi-file-earmark-lock"></i><span>Desarchivadas</span>
        </a>
    </nav>
</aside>

<main class="main-panel">
    <nav class="topbar navbar navbar-expand-lg">
        <div class="container-fluid px-0">
            <button class="btn icon-btn d-lg-none" type="button" id="sidebarToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <span class="eyebrow">Ministerio Publico</span>
                <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
            </div>
            <div class="topbar-actions">
                <span class="status-dot"></span>
                <span class="d-none d-md-inline">Sistema interno</span>
            </div>
        </div>
    </nav>
    <section class="content-wrap">
