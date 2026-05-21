<?php
declare(strict_types=1);
?>
    </section>
</main>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="appToast" class="toast border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="bi bi-info-circle me-2"></i>
            <strong class="me-auto" id="toastTitle">Sistema</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
        <div class="toast-body" id="toastBody"></div>
    </div>
</div>

<script>
    window.API_BASE = '<?= htmlspecialchars($apiBase, ENT_QUOTES) ?>';
    window.PUBLIC_URL = '<?= htmlspecialchars($publicUrl, ENT_QUOTES) ?>';
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= htmlspecialchars($publicUrl) ?>/assets/js/carpetas.js"></script>
<script src="<?= htmlspecialchars($publicUrl) ?>/assets/js/prestamos.js"></script>
<script src="<?= htmlspecialchars($publicUrl) ?>/assets/js/devoluciones.js"></script>
<script src="<?= htmlspecialchars($publicUrl) ?>/assets/js/reportes.js"></script>
</body>
</html>
