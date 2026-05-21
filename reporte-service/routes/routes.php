<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/ReporteController.php';

return function (string $method, array $segments, array $input, array $query): array {
    $controller = new ReporteController();

    try {
        if (($segments[0] ?? '') !== 'reportes' || $method !== 'GET') {
            return [
                'success' => false,
                'message' => 'Ruta de reportes no encontrada',
                'data' => null,
                'status' => 404,
            ];
        }

        $type = $segments[1] ?? '';
        if ($type === 'dashboard') {
            return $controller->dashboard();
        }

        if (in_array($type, ['carpetas', 'prestadas', 'devueltas', 'desarchivadas', 'movimientos'], true)) {
            return $controller->generate($type, $query);
        }

        return [
            'success' => false,
            'message' => 'Reporte no encontrado',
            'data' => null,
            'status' => 404,
        ];
    } catch (InvalidArgumentException $exception) {
        return [
            'success' => false,
            'message' => $exception->getMessage(),
            'data' => null,
            'status' => 422,
        ];
    }
};
